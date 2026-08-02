<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $orders = Auth::user()->orders()->with('items')->latest()->take(5)->get();
        $orderCount = Auth::user()->orders()->count();

        return view('shop.dashboard', compact('orders', 'orderCount'));
    }

    public function orders()
    {
        $orders = Auth::user()->orders()->with('items')->latest()->paginate(10);
        return view('shop.orders', compact('orders'));
    }

    public function orderDetails($id)
    {
        $order = Auth::user()->orders()->with(['items', 'address'])->findOrFail($id);
        return view('shop.order-details', compact('order'));
    }
}
