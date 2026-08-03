<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Mail\OrderConfirmation;
use Illuminate\Support\Facades\Mail;
use App\Models\Coupon;


class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Auth::user()->cart;

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $cartItems = $cart->items()->with('product')->get();
        $addresses = Auth::user()->addresses;
        $total = $cartItems->sum(fn($item) => $item->price * $item->quantity);

        return view('shop.checkout', compact('cartItems', 'addresses', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'address_id' => 'required_without:recipient_name|nullable|exists:addresses,id',
            'recipient_name' => 'required_without:address_id|nullable|string',
            'phone' => 'required_without:address_id|nullable|string',
            'address_line' => 'required_without:address_id|nullable|string',
            'city' => 'required_without:address_id|nullable|string',
            'payment_method' => 'required|in:cod,sslcommerz',
        ]);

        $cart = Auth::user()->cart;
        $cartItems = $cart->items()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Your cart is empty.');
        }

        foreach ($cartItems as $item) {
            if ($item->quantity > $item->product->stock) {
                return back()->with('error', "Not enough stock for {$item->product->name}");
            }
        }

        DB::beginTransaction();
        try {
            if ($request->address_id) {
                $addressId = $request->address_id;
            } else {
                $address = Address::create([
                    'user_id' => Auth::id(),
                    'recipient_name' => $request->recipient_name,
                    'phone' => $request->phone,
                    'address_line' => $request->address_line,
                    'city' => $request->city,
                    'district' => $request->district,
                    'postal_code' => $request->postal_code,
                ]);
                $addressId = $address->id;
            }

            $subtotal = $cartItems->sum(fn($item) => $item->price * $item->quantity);

            // --- Coupon Discount Calculate ---
            $discount = 0;
            $couponCode = session('applied_coupon');
            $coupon = null;

            if ($couponCode) {
                $coupon = \App\Models\Coupon::where('code', $couponCode)->first();
                if ($coupon && $coupon->isValid($subtotal)) {
                    $discount = $coupon->calculateDiscount($subtotal);
                } else {
                    $coupon = null; // invalid hole use korbo na
                }
            }

            $shippingCost = (float) \App\Models\Setting::get('shipping_cost', 60);

            // Free shipping threshold thakle check koro
            $freeShippingThreshold = \App\Models\Setting::get('free_shipping_threshold');
            if ($freeShippingThreshold && $subtotal >= $freeShippingThreshold) {
                $shippingCost = 0;
            }

            $total = $subtotal - $discount + $shippingCost;

            $order = Order::create([
                'user_id' => Auth::id(),
                'address_id' => $addressId,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping_cost' => $shippingCost,
                'total' => $total,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'payment_method' => $request->payment_method,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'price' => $item->price,
                    'cost_price' => $item->product->cost_price,
                    'quantity' => $item->quantity,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            // Coupon usage count ekhanei barabo, order successfully create howar por
            if ($coupon) {
                $coupon->increment('used_count');
            }

            DB::commit();

            if ($request->payment_method === 'cod') {
                $cart->items()->delete();
                session()->forget('applied_coupon');

                try {
                    Mail::to($order->user->email)->send(new \App\Mail\OrderConfirmation($order));
                } catch (\Exception $e) {
                    \Log::error('Order confirmation email failed: ' . $e->getMessage());
                }

                return redirect()->route('order.success', $order->id)->with('success', 'Order placed successfully!');
            }

            return redirect()->route('payment.initiate', $order->id);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
    public function success($orderId)
    {
        $order = Order::with('items')->where('user_id', Auth::id())->findOrFail($orderId);
        return view('shop.order-success', compact('order'));
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['coupon_code' => 'required|string']);

        $cart = Auth::user()->cart;
        $subtotal = $cart->items->sum(fn($item) => $item->price * $item->quantity);

        $coupon = \App\Models\Coupon::where('code', strtoupper($request->coupon_code))->first();

        if (!$coupon || !$coupon->isValid($subtotal)) {
            return back()->with('error', 'Invalid or expired coupon code.');
        }

        session(['applied_coupon' => $coupon->code]);

        return back()->with('success', 'Coupon applied successfully!');
    }
}
