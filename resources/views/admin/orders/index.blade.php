@extends('admin.layouts.app')
@section('title', 'Orders')

@section('content')
    <h3 class="mb-4">Orders</h3>

    <form method="GET" class="d-flex gap-2 mb-3">
        <input type="text" name="search" class="form-control" placeholder="Search order number..."
            value="{{ request('search') }}">
        <select name="status" class="form-control" style="max-width: 200px;">
            <option value="">All Status</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
            <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
        <button class="btn btn-primary">Filter</button>
    </form>

    <div class="card p-3 mb-3">
        <h6>Export Report</h6>
        <form action="{{ route('admin.orders.export') }}" method="GET" class="d-flex gap-2 align-items-end flex-wrap">
            <div>
                <label class="form-label small mb-1">Start Date</label>
                <input type="date" name="start_date" class="form-control form-control-sm">
            </div>
            <div>
                <label class="form-label small mb-1">End Date</label>
                <input type="date" name="end_date" class="form-control form-control-sm">
            </div>
            <div>
                <label class="form-label small mb-1">Format</label>
                <select name="format" class="form-control form-control-sm">
                    <option value="xlsx">Excel (.xlsx)</option>
                    <option value="csv">CSV (.csv)</option>
                    <option value="pdf">PDF</option>
                </select>
            </div>
            <button class="btn btn-success btn-sm"><i class="bi bi-download"></i> Export</button>
        </form>
    </div>

    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Items</th>
                <th>Total</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ $order->items->count() }} item(s)</td>
                    <td>৳{{ number_format($order->total, 2) }}</td>
                    <td>
                        <span class="badge bg-{{ $order->payment_status == 'paid' ? 'success' : 'warning' }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                        <br><small>{{ strtoupper($order->payment_method) }}</small>
                    </td>
                    <td>
                        <span
                            class="badge bg-{{ match ($order->status) {
                                'pending' => 'secondary',
                                'processing' => 'info',
                                'shipped' => 'primary',
                                'delivered' => 'success',
                                'cancelled' => 'danger',
                            } }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td>{{ $order->created_at->format('d M, Y') }}</td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary">View</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No orders found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $orders->links() }}
@endsection
