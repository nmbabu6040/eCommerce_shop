@extends('admin.layouts.app')
@section('title', 'Customer Details')

@section('content')
    <h3 class="mb-4">{{ $customer->name }}</h3>

    <div class="row">
        <div class="col-md-4">
            <div class="card p-4 mb-4">
                <h5>Customer Info</h5>
                <p><strong>Name:</strong> {{ $customer->name }}</p>
                <p><strong>Email:</strong> {{ $customer->email }}</p>
                <p><strong>Phone:</strong> {{ $customer->phone ?? '-' }}</p>
                <p><strong>Joined:</strong> {{ $customer->created_at->format('d M, Y') }}</p>
                <p><strong>Total Spent:</strong> ৳{{ number_format($totalSpent, 2) }}</p>
                <p><strong>Total Orders:</strong> {{ $orders->count() }}</p>
                <p>
                    <strong>Status:</strong>
                    <span class="badge bg-{{ $customer->is_blocked ? 'danger' : 'success' }}">
                        {{ $customer->is_blocked ? 'Blocked' : 'Active' }}
                    </span>
                </p>

                <form action="{{ route('admin.customers.toggle-block', $customer) }}" method="POST"
                    onsubmit="return confirm('{{ $customer->is_blocked ? 'Unblock' : 'Block' }} this customer?')">
                    @csrf @method('PATCH')
                    <button class="btn btn-{{ $customer->is_blocked ? 'success' : 'warning' }} w-100">
                        {{ $customer->is_blocked ? 'Unblock Customer' : 'Block Customer' }}
                    </button>
                </form>
            </div>

            <div class="card p-4">
                <h5>Addresses</h5>
                @forelse ($addresses as $address)
                    <div class="mb-2 pb-2 border-bottom">
                        <strong>{{ $address->recipient_name }}</strong><br>
                        {{ $address->phone }}<br>
                        {{ $address->address_line }}, {{ $address->city }}
                    </div>
                @empty
                    <p class="text-muted">No saved addresses.</p>
                @endforelse
            </div>
        </div>

        <div class="col-md-8">
            <div class="card p-4">
                <h5>Order History</h5>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                                <td>{{ $order->items->count() }}</td>
                                <td>৳{{ number_format($order->total, 2) }}</td>
                                <td>{{ ucfirst($order->payment_status) }}</td>
                                <td><span class="badge bg-secondary">{{ ucfirst($order->status) }}</span></td>
                                <td>{{ $order->created_at->format('d M, Y') }}</td>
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
    </div>
@endsection
