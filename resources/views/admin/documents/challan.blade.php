@extends('admin.documents.layout')

@section('doc-title', 'Delivery Challan')
@section('doc-meta')
    Challan #: {{ $order->order_number }}<br>
    Date: {{ now()->format('d M, Y') }}
@endsection

@section('body')
    <div style="display: table; width: 100%; margin-bottom: 15px;">
        <div style="display: table-cell; width: 60%;">
            <div class="section-title">Deliver To</div>
            {{ $order->user->name }}<br>
            @if ($order->address)
                {{ $order->address->phone }}<br>
                {{ $order->address->address_line }}, {{ $order->address->city }}
            @endif
        </div>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>#</th>
                <th>Item Description</th>
                <th class="text-end">Quantity</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td class="text-end">{{ $item->quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 60px; display: table; width: 100%;">
        <div style="display: table-cell; width: 50%;">
            _______________________<br>
            Delivered By
        </div>
        <div style="display: table-cell; width: 50%; text-align: right;">
            _______________________<br>
            Received By (Signature)
        </div>
    </div>
@endsection
