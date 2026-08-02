<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Syedmahamudul\Sslcommerz\Facades\Sslcommerz;
use App\Mail\OrderConfirmation;
use Illuminate\Support\Facades\Mail;
use App\Models\Coupon;

class PaymentController extends Controller
{
    public function initiate(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        $transactionId = 'ORD' . $order->id . '_' . time();

        // Order e transaction_id save kore rakhbo, success callback e match korar jonno
        $order->update(['transaction_id' => $transactionId]);

        try {
            $response = Sslcommerz::init([
                'total_amount' => $order->total,
                'product_name' => 'Order #' . $order->order_number,
                'product_category' => 'General',
                'tran_id' => $transactionId,
            ])
                ->setCustomer([
                    'name' => $order->address->recipient_name,
                    'email' => Auth::user()->email,
                    'phone' => $order->address->phone,
                    'address' => $order->address->address_line,
                    'city' => $order->address->city,
                    'country' => 'Bangladesh',
                    'postcode' => $order->address->postal_code ?? '1000',
                ])
                ->setShipping([
                    'method' => 'NO',
                    'name' => $order->address->recipient_name,
                    'address' => $order->address->address_line,
                    'city' => $order->address->city,
                    'country' => 'Bangladesh',
                    'postcode' => $order->address->postal_code ?? '1000',
                ])
                ->execute();

            if ($response->success()) {
                return redirect($response->gatewayPageURL());
            }

            return redirect()->route('cart.index')->with('error', 'Payment initiation failed: ' . $response->error());
        } catch (\Exception $e) {
            Log::error('SSLCommerz init error', ['message' => $e->getMessage()]);
            return redirect()->route('cart.index')->with('error', 'Something went wrong with payment.');
        }
    }

    public function success(Request $request)
    {
        $transactionId = $request->input('tran_id');
        $amount = $request->input('amount');

        $order = Order::where('transaction_id', $transactionId)->first();

        if (!$order) {
            return redirect()->route('home')->with('error', 'Order not found.');
        }

        if (Sslcommerz::validate($request->all(), $transactionId, $amount)) {
            $order->update([
                'payment_status' => 'paid',
                'status' => 'processing',
            ]);

            // Cart clear kore dibo
            $cart = $order->user->cart;
            if ($cart) {
                $cart->items()->delete();
            }

            try {
                Mail::to($order->user->email)->send(new OrderConfirmation($order));
            } catch (\Exception $e) {
                \Log::error('Order confirmation email failed: ' . $e->getMessage());
            }

            return redirect()->route('order.success', $order->id)->with('success', 'Payment successful!');
        }

        $order->update(['payment_status' => 'failed']);
        return redirect()->route('payment.failed')->with('error', 'Payment validation failed.');
    }

    public function failed(Request $request)
    {
        $transactionId = $request->input('tran_id');
        if ($transactionId) {
            Order::where('transaction_id', $transactionId)->update(['payment_status' => 'failed']);
        }
        return view('shop.payment-failed');
    }

    public function cancel(Request $request)
    {
        $transactionId = $request->input('tran_id');
        if ($transactionId) {
            Order::where('transaction_id', $transactionId)->update(['status' => 'cancelled']);
        }
        return redirect()->route('cart.index')->with('error', 'Payment was cancelled.');
    }

    public function ipn(Request $request)
    {
        $transactionId = $request->input('tran_id');
        $amount = $request->input('amount');

        if (Sslcommerz::validate($request->all(), $transactionId, $amount)) {
            Order::where('transaction_id', $transactionId)->update([
                'payment_status' => 'paid',
                'status' => 'processing',
            ]);
        }

        return response()->json(['status' => 'success']);
    }
}
