@extends('admin.layouts.app')
@section('title', 'Newsletter Subscribers')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Newsletter Subscribers ({{ $totalActive }} active)</h3>
        <a href="{{ route('admin.subscribers.export') }}" class="btn btn-success"><i class="bi bi-download"></i> Export CSV</a>
    </div>

    <form method="GET" class="d-flex gap-2 mb-3">
        <input type="text" name="search" class="form-control" placeholder="Search email..." value="{{ request('search') }}">
        <button class="btn btn-primary">Search</button>
    </form>

    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Email</th>
                <th>Status</th>
                <th>Subscribed On</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($subscribers as $subscriber)
                <tr>
                    <td>{{ $subscriber->email }}</td>
                    <td><span
                            class="badge bg-{{ $subscriber->is_active ? 'success' : 'secondary' }}">{{ $subscriber->is_active ? 'Active' : 'Unsubscribed' }}</span>
                    </td>
                    <td>{{ $subscriber->created_at->format('d M, Y') }}</td>
                    <td>
                        <form action="{{ route('admin.subscribers.destroy', $subscriber) }}" method="POST"
                            onsubmit="return confirm('Remove this subscriber?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Remove</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No subscribers yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $subscribers->links() }}
@endsection
