@extends('admin.documents.layout')

@section('doc-title', 'Money Receipt')
@section('doc-meta')
    Receipt #: {{ $order->order_number }}<br>
    Date: {{ now()->format('d M, Y') }}
@endsection

@section('body')
    <div class="section-title">Received From</div>
    <p>{{ $order->user->name }}<br>{{ $order->user->email }}</p>

    <table class="items">
        <thead>
            <tr>
                <th>Description</th>
                <th class="text-end">Amount</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Payment for Order #{{ $order->order_number }}</td>
                <td class="text-end">৳{{ number_format($order->total, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="total-box">
        <table>
            <tr class="grand-total">
                <td>Amount Received</td>
                <td class="text-end">৳{{ number_format($order->total, 2) }}</td>
            </tr>
        </table>
    </div>

    <p style="margin-top: 20px;">Payment Method: <strong>{{ strtoupper($order->payment_method) }}</strong></p>
    <p>Status: <span class="badge">{{ ucfirst($order->payment_status) }}</span></p>

    <div style="margin-top: 60px;">
        _______________________<br>
        Authorized Signature
    </div>
@endsection
