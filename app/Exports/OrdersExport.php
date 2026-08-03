<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OrdersExport implements FromCollection, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        $query = Order::with(['user', 'items']);

        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }
        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        return $query->latest()->get();
    }

    public function headings(): array
    {
        return [
            'Order Number',
            'Customer Name',
            'Customer Email',
            'Items Count',
            'Subtotal',
            'Discount',
            'Shipping',
            'Total',
            'Payment Method',
            'Payment Status',
            'Order Status',
            'Date',
        ];
    }

    public function map($order): array
    {
        return [
            $order->order_number,
            $order->user->name ?? 'N/A',
            $order->user->email ?? 'N/A',
            $order->items->count(),
            $order->subtotal,
            $order->discount,
            $order->shipping_cost,
            $order->total,
            strtoupper($order->payment_method),
            ucfirst($order->payment_status),
            ucfirst($order->status),
            $order->created_at->format('Y-m-d H:i'),
        ];
    }
}
