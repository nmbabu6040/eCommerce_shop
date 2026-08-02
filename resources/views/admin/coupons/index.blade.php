@extends('admin.layouts.app')
@section('title', 'Coupons')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Coupons</h3>
        <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary">+ Add Coupon</a>
    </div>

    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Code</th>
                <th>Type</th>
                <th>Value</th>
                <th>Used</th>
                <th>Expires</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($coupons as $coupon)
                <tr>
                    <td><strong>{{ $coupon->code }}</strong></td>
                    <td>{{ ucfirst($coupon->type) }}</td>
                    <td>{{ $coupon->type == 'percentage' ? $coupon->value . '%' : '৳' . $coupon->value }}</td>
                    <td>{{ $coupon->used_count }} / {{ $coupon->usage_limit ?? '∞' }}</td>
                    <td>{{ $coupon->expires_at?->format('d M, Y') ?? 'Never' }}</td>
                    <td>{{ $coupon->is_active ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST"
                            onsubmit="return confirm('Delete coupon?')" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No coupons yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $coupons->links() }}
@endsection
