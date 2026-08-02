@extends('layouts.shop')
@section('title', 'My Dashboard')

@section('content')
    <div class="row">
        <div class="col-md-3">
            @include('shop.partials.dashboard-menu')
        </div>

        <div class="col-md-9">
            <h4 class="mb-4">Welcome, {{ auth()->user()->name }}</h4>

            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card p-3 text-center">
                        <h3>{{ $orderCount }}</h3>
                        <p class="mb-0 text-muted">Total Orders</p>
                    </div>
                </div>
            </div>

            <h5>Recent Orders</h5>
            <table class="table bg-white">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Items</th>
                        <th>Total</th>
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
                            <td><span class="badge bg-secondary">{{ ucfirst($order->status) }}</span></td>
                            <td>{{ $order->created_at->format('d M, Y') }}</td>
                            <td><a href="{{ route('orders.details', $order->id) }}"
                                    class="btn btn-sm btn-outline-primary">View</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No orders yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
