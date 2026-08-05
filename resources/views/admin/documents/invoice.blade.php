@extends('admin.documents.layout')

@section('doc-title', 'Invoice')
@section('doc-meta')
    Invoice #: {{ $order->order_number }}<br>
    Date: {{ $order->created_at->format('d M, Y') }}
@endsection

@section('body')
    <div style="display: table; width: 100%; margin-bottom: 15px;">
        <div style="display: table-cell; width: 50%;">
            <div class="section-title">Billed To</div>
            {{ $order->user->name }}<br>
            {{ $order->user->email }}<br>
            @if ($order->address)
                {{ $order->address->phone }}<br>
                {{ $order->address->address_line }}, {{ $order->address->city }}
            @endif
        </div>
        <div style="display: table-cell; width: 50%; text-align: right;">
            <div class="section-title">Payment Info</div>
            Method: {{ strtoupper($order->payment_method) }}<br>
            Status: <span class="badge">{{ ucfirst($order->payment_status) }}</span>
        </div>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>Item</th>
                <th class="text-end">Qty</th>
                <th class="text-end">Price</th>
                <th class="text-end">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td class="text-end">{{ $item->quantity }}</td>
                    <td class="text-end">৳{{ number_format($item->price, 2) }}</td>
                    <td class="text-end">৳{{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="total-box">
        <table>
            <tr>
                <td>Subtotal</td>
                <td class="text-end">৳{{ number_format($order->subtotal, 2) }}</td>
            </tr>
            @if ($order->discount > 0)
                <tr>
                    <td>Discount</td>
                    <td class="text-end">-৳{{ number_format($order->discount, 2) }}</td>
                </tr>
            @endif
            <tr>
                <td>Shipping</td>
                <td class="text-end">৳{{ number_format($order->shipping_cost, 2) }}</td>
            </tr>
            <tr class="grand-total">
                <td>Total</td>
                <td class="text-end">৳{{ number_format($order->total, 2) }}</td>
            </tr>
        </table>
    </div>
@endsection
