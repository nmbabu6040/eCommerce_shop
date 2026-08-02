@extends('layouts.shop')
@section('title', 'My Orders')

@section('content')
    <div class="row">
        <div class="col-md-3">
            @include('shop.partials.dashboard-menu')
        </div>

        <div class="col-md-9">
            <h4 class="mb-4">My Orders</h4>

            <table class="table bg-white">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>{{ $order->order_number }}</td>
                            <td>{{ $order->items->count() }} item(s)</td>
                            <td>৳{{ number_format($order->total, 2) }}</td>
                            <td>{{ ucfirst($order->payment_status) }}</td>
                            <td><span class="badge bg-secondary">{{ ucfirst($order->status) }}</span></td>
                            <td>{{ $order->created_at->format('d M, Y') }}</td>
                            <td><a href="{{ route('orders.details', $order->id) }}"
                                    class="btn btn-sm btn-outline-primary">View</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $orders->links() }}
        </div>
    </div>
@endsection
