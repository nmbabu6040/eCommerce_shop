<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'customer')->withCount('orders')->withSum('orders as total_spent', 'total');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer)
    {
        if ($customer->role !== 'customer') {
            abort(404);
        }

        $orders = $customer->orders()->with('items')->latest()->get();
        $totalSpent = $orders->where('payment_status', 'paid')->sum('total');
        $addresses = $customer->addresses;

        return view('admin.customers.show', compact('customer', 'orders', 'totalSpent', 'addresses'));
    }

    public function toggleBlock(User $customer)
    {
        if ($customer->role !== 'customer') {
            abort(403);
        }

        $customer->update(['is_blocked' => !$customer->is_blocked]);

        return back()->with('success', $customer->is_blocked ? 'Customer blocked.' : 'Customer unblocked.');
    }
}
