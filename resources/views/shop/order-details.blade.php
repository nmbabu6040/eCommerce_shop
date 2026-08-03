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


                @if ($order->status === 'delivered')
                    <div class="card p-4 mt-3">
                        @if ($order->returnRequest)
                            <h5>Return/Refund Request</h5>
                            <p><strong>Type:</strong> {{ ucfirst($order->returnRequest->type) }}</p>
                            <p><strong>Reason:</strong> {{ $order->returnRequest->reason }}</p>
                            <p><strong>Status:</strong>
                                <span
                                    class="badge bg-{{ $order->returnRequest->status === 'approved' ? 'success' : ($order->returnRequest->status === 'rejected' ? 'danger' : 'secondary') }}">
                                    {{ ucfirst($order->returnRequest->status) }}
                                </span>
                            </p>
                            @if ($order->returnRequest->admin_note)
                                <p><strong>Admin Note:</strong> {{ $order->returnRequest->admin_note }}</p>
                            @endif
                        @else
                            <h5>Need to return this order?</h5>
                            @if (session('error'))
                                <div class="alert alert-danger">{{ session('error') }}</div>
                            @endif
                            <form action="{{ route('orders.return-request', $order) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Request Type</label>
                                    <select name="type" class="form-control" required>
                                        <option value="refund">Refund</option>
                                        <option value="return">Return</option>
                                        <option value="exchange">Exchange</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Reason</label>
                                    <textarea name="reason" class="form-control" rows="3"
                                        placeholder="Please explain why you want to return/refund this order (min 10 characters)" required></textarea>
                                </div>
                                <button class="btn btn-warning">Submit Request</button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
