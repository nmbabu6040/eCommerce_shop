@extends('admin.documents.layout')

@section('doc-title', 'Return Slip')
@section('doc-meta')
    Order #: {{ $order->order_number }}<br>
    Date: {{ now()->format('d M, Y') }}
@endsection

@section('body')
    <div class="section-title">Customer</div>
    <p>{{ $order->user->name }}<br>{{ $order->user->email }}</p>

    @if ($order->returnRequest)
        <div class="section-title">Return Reason</div>
        <p>{{ $order->returnRequest->reason }}</p>
        <p>Type: <strong>{{ ucfirst($order->returnRequest->type) }}</strong> | Status: <span
                class="badge">{{ ucfirst($order->returnRequest->status) }}</span></p>
    @endif

    <table class="items">
        <thead>
            <tr>
                <th>Item</th>
                <th class="text-end">Qty</th>
                <th class="text-end">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }}</td>
                    <td class="text-end">{{ $item->quantity }}</td>
                    <td class="text-end">৳{{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 60px; display: table; width: 100%;">
        <div style="display: table-cell; width: 50%;">
            _______________________<br>
            Returned By
        </div>
        <div style="display: table-cell; width: 50%; text-align: right;">
            _______________________<br>
            Received By
        </div>
    </div>
@endsection
