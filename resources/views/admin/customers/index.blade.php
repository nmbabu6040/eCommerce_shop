@extends('admin.layouts.app')
@section('title', 'Customers')

@section('content')
    <h3 class="mb-4">Customers</h3>

    <form method="GET" class="d-flex gap-2 mb-3">
        <input type="text" name="search" class="form-control" placeholder="Search by name or email..."
            value="{{ request('search') }}">
        <button class="btn btn-primary">Search</button>
    </form>

    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Orders</th>
                <th>Total Spent</th>
                <th>Joined</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($customers as $customer)
                <tr>
                    <td>{{ $customer->name }}</td>
                    <td>{{ $customer->email }}</td>
                    <td>{{ $customer->phone ?? '-' }}</td>
                    <td>{{ $customer->orders_count }}</td>
                    <td>৳{{ number_format($customer->total_spent ?? 0, 2) }}</td>
                    <td>{{ $customer->created_at->format('d M, Y') }}</td>
                    <td>
                        <span class="badge bg-{{ $customer->is_blocked ? 'danger' : 'success' }}">
                            {{ $customer->is_blocked ? 'Blocked' : 'Active' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.customers.show', $customer) }}" class="btn btn-sm btn-primary">View</a>
                        <form action="{{ route('admin.customers.toggle-block', $customer) }}" method="POST"
                            class="d-inline"
                            onsubmit="return confirm('{{ $customer->is_blocked ? 'Unblock' : 'Block' }} this customer?')">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-{{ $customer->is_blocked ? 'success' : 'warning' }}">
                                {{ $customer->is_blocked ? 'Unblock' : 'Block' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No customers yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $customers->links() }}
@endsection
