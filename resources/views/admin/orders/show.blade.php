@extends('admin.layouts.app')
@section('title', 'Order #' . $order->order_number)

@section('content')
    <h3 class="mb-4">Order #{{ $order->order_number }}</h3>

    <div class="row">
        <div class="col-md-8">
            <div class="card p-4 mb-4">
                <h5>Items</h5>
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
        </div>

        <div class="col-md-4">
            <div class="card p-4 mb-4">
                <h5>Customer</h5>
                <p><strong>{{ $order->user->name }}</strong><br>{{ $order->user->email }}</p>

                @if ($order->address)
                    <h6>Shipping Address</h6>
                    <p>
                        {{ $order->address->recipient_name }}<br>
                        {{ $order->address->phone }}<br>
                        {{ $order->address->address_line }}, {{ $order->address->city }}
                    </p>
                @endif
            </div>

            <div class="card p-4">
                <h5>Update Status</h5>
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="status" class="form-control mb-3">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing
                        </option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button class="btn btn-primary w-100">Update Status</button>
                </form>

                <hr>
                <p class="mb-0"><strong>Payment:</strong> {{ ucfirst($order->payment_method) }}</p>
                <p>
                    <strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}
                    @if ($order->payment_status !== 'paid')
                        <form action="{{ route('admin.orders.mark-paid', $order) }}" method="POST" class="d-inline ms-2"
                            onsubmit="return confirm('Mark this order as paid?')">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-outline-success">Mark as Paid</button>
                        </form>
                    @endif
                </p>
            </div>
        </div>
    </div>
@endsection
