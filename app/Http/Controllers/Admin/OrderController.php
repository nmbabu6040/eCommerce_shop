<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Exports\OrdersExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%');
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'address', 'items.product']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order->status = $request->status;

        // COD order "Delivered" hole payment_status auto "paid" kore dibo
        if ($request->status === 'delivered' && $order->payment_method === 'cod' && $order->payment_status !== 'paid') {
            $order->payment_status = 'paid';
        }

        // Order cancel hole payment status "failed"/"unpaid" e ফেরত rakhbo (jodi already paid na thake)
        if ($request->status === 'cancelled' && $order->payment_status === 'unpaid') {
            // stock ফেরত dewa bhalo practice, optional
            foreach ($order->items as $item) {
                if ($item->product) {
                    $item->product->increment('stock', $item->quantity);
                }
            }
        }

        $order->save();

        return back()->with('success', 'Order status updated successfully.');
    }

    public function export(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $format = $request->format ?? 'xlsx'; // xlsx, csv, pdf

        if ($format === 'pdf') {
            return $this->exportPdf($startDate, $endDate);
        }

        $extension = $format === 'csv' ? 'csv' : 'xlsx';
        $filename = 'orders_report_' . now()->format('Y-m-d_His') . '.' . $extension;

        return Excel::download(new OrdersExport($startDate, $endDate), $filename);
    }

    private function exportPdf($startDate, $endDate)
    {
        $query = Order::with(['user', 'items']);

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $orders = $query->latest()->get();
        $totalAmount = $orders->sum('total');

        $pdf = Pdf::loadView('admin.orders.report-pdf', compact('orders', 'startDate', 'endDate', 'totalAmount'));

        return $pdf->download('orders_report_' . now()->format('Y-m-d_His') . '.pdf');
    }


    public function markAsPaid(Order $order)
    {
        $order->update(['payment_status' => 'paid']);
        return back()->with('success', 'Order marked as paid.');
    }
}
