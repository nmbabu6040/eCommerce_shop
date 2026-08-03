@extends('admin.layouts.app')
@section('title', 'Reviews')

@section('content')
    <h3 class="mb-4">Product Reviews</h3>

    <form method="GET" class="d-flex gap-2 mb-3">
        <input type="text" name="search" class="form-control" placeholder="Search comment..."
            value="{{ request('search') }}">
        <select name="rating" class="form-control" style="max-width: 150px;">
            <option value="">All Ratings</option>
            @for ($i = 5; $i >= 1; $i--)
                <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>{{ $i }} Star
                </option>
            @endfor
        </select>
        <button class="btn btn-primary">Filter</button>
    </form>

    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Product</th>
                <th>Customer</th>
                <th>Rating</th>
                <th>Comment</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($reviews as $review)
                <tr>
                    <td>
                        @if ($review->product)
                            <a href="{{ route('products.show', $review->product->slug) }}"
                                target="_blank">{{ Str::limit($review->product->name, 30) }}</a>
                        @else
                            <span class="text-muted">Product deleted</span>
                        @endif
                    </td>
                    <td>{{ $review->user->name ?? 'N/A' }}</td>
                    <td class="text-warning">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                        @endfor
                    </td>
                    <td>{{ Str::limit($review->comment, 60) ?: '-' }}</td>
                    <td>{{ $review->created_at->format('d M, Y') }}</td>
                    <td>
                        <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST"
                            onsubmit="return confirm('Delete this review?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No reviews yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $reviews->links() }}
@endsection
