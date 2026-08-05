<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class DocumentController extends Controller
{
    public function invoice(Order $order)
    {
        $order->load(['user', 'address', 'items']);
        $pdf = Pdf::loadView('admin.documents.invoice', compact('order'));
        return $pdf->stream('Invoice-' . $order->order_number . '.pdf');
    }

    public function challan(Order $order)
    {
        $order->load(['user', 'address', 'items']);
        $pdf = Pdf::loadView('admin.documents.challan', compact('order'));
        return $pdf->stream('Challan-' . $order->order_number . '.pdf');
    }

    public function receipt(Order $order)
    {
        $order->load(['user', 'address', 'items']);
        $pdf = Pdf::loadView('admin.documents.receipt', compact('order'));
        return $pdf->stream('Receipt-' . $order->order_number . '.pdf');
    }

    public function returnSlip(Order $order)
    {
        $order->load(['user', 'address', 'items', 'returnRequest']);
        $pdf = Pdf::loadView('admin.documents.return-slip', compact('order'));
        return $pdf->stream('ReturnSlip-' . $order->order_number . '.pdf');
    }
}
