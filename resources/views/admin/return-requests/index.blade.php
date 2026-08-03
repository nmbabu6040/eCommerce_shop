@extends('admin.layouts.app')
@section('title', 'Return Requests')

@section('content')
    <h3 class="mb-4">Return / Refund Requests</h3>

    <form method="GET" class="d-flex gap-2 mb-3">
        <select name="status" class="form-control" style="max-width: 200px;">
            <option value="">All Status</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>
        <button class="btn btn-primary">Filter</button>
    </form>

    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Type</th>
                <th>Status</th>
                <th>Requested On</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($requests as $req)
                <tr>
                    <td>{{ $req->order->order_number }}</td>
                    <td>{{ $req->user->name }}</td>
                    <td>{{ ucfirst($req->type) }}</td>
                    <td>
                        <span
                            class="badge bg-{{ $req->status === 'approved' ? 'success' : ($req->status === 'rejected' ? 'danger' : ($req->status === 'completed' ? 'primary' : 'secondary')) }}">
                            {{ ucfirst($req->status) }}
                        </span>
                    </td>
                    <td>{{ $req->created_at->format('d M, Y') }}</td>
                    <td><a href="{{ route('admin.return-requests.show', $req) }}" class="btn btn-sm btn-primary">Review</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No return requests yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $requests->links() }}
@endsection
