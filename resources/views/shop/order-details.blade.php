@extends('layouts.shop')
@section('title', 'Order Details')

@section('content')
    <div class="row">
        <div class="col-md-3">
            @include('shop.partials.dashboard-menu')
        </div>

        <div class="col-md-9">
            <h4 class="mb-4">Order #{{ $order->order_number }}</h4>

            <div class="card p-4 mb-4">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>৳{{ number_format($item->price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>৳{{ number_format($item->price * $item->quantity, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="text-end">
                    <p>Subtotal: ৳{{ number_format($order->subtotal, 2) }}</p>
                    <p>Shipping: ৳{{ number_format($order->shipping_cost, 2) }}</p>
                    <h5>Total: ৳{{ number_format($order->total, 2) }}</h5>
                </div>
            </div>

            <div class="card p-4">
                <h5>Status: <span class="badge bg-secondary">{{ ucfirst($order->status) }}</span></h5>
                <p><strong>Payment:</strong> {{ ucfirst($order->payment_method) }} — {{ ucfirst($order->payment_status) }}
                </p>

                @if ($order->address)
                    <h6 class="mt-3">Shipping Address</h6>
                    <p>
                        {{ $order->address->recipient_name }}<br>
                        {{ $order->address->phone }}<br>
                        {{ $order->address->address_line }}, {{ $order->address->city }}
                    </p>
                @endif
            </div>
        </div>
    </div>
@endsection
