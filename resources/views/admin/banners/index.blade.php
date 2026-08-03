@extends('admin.layouts.app')
@section('title', 'Banners')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Homepage Banners</h3>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary">+ Add Banner</a>
    </div>

    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Order</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($banners as $banner)
                <tr>
                    <td><img src="{{ asset('storage/' . $banner->image) }}" width="120"></td>
                    <td>{{ $banner->title }}</td>
                    <td>{{ $banner->sort_order }}</td>
                    <td>{{ $banner->is_active ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Delete banner?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No banners yet. Homepage will show default banner.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
