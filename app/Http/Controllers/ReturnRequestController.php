<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ReturnRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReturnRequestController extends Controller
{
    public function store(Request $request, Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->status !== 'delivered') {
            return back()->with('error', 'Return requests can only be made for delivered orders.');
        }

        if ($order->returnRequest) {
            return back()->with('error', 'A return request already exists for this order.');
        }

        $request->validate([
            'type' => 'required|in:refund,return,exchange',
            'reason' => 'required|string|min:10|max:1000',
        ]);

        ReturnRequest::create([
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'type' => $request->type,
            'reason' => $request->reason,
        ]);

        return back()->with('success', 'Your return/refund request has been submitted. We will review it soon.');
    }
}
