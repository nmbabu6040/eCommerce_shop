<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReturnRequest;
use Illuminate\Http\Request;

class ReturnRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = ReturnRequest::with(['order', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $requests = $query->latest()->paginate(15)->withQueryString();

        return view('admin.return-requests.index', compact('requests'));
    }

    public function show(ReturnRequest $returnRequest)
    {
        $returnRequest->load(['order.items', 'user']);
        return view('admin.return-requests.show', compact('returnRequest'));
    }

    public function update(Request $request, ReturnRequest $returnRequest)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected,completed',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        $returnRequest->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note,
        ]);

        // Approved/Completed hole order status o "cancelled"/refunded flow e newa jete pare (optional, business rule অনুযায়ী)
        if ($request->status === 'completed') {
            $returnRequest->order->update(['payment_status' => 'refunded']);
        }

        return back()->with('success', 'Return request updated.');
    }
}
