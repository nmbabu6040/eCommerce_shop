@extends('admin.layouts.app')
@section('title', 'Brands')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Brands</h3>
        <a href="{{ route('admin.brands.create') }}" class="btn btn-primary">+ Add Brand</a>
    </div>

    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Logo</th>
                <th>Name</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($brands as $brand)
                <tr>
                    <td>
                        @if ($brand->logo)
                            <img src="{{ asset('storage/' . $brand->logo) }}" width="50">
                        @endif
                    </td>
                    <td>{{ $brand->name }}</td>
                    <td>{{ $brand->is_active ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <a href="{{ route('admin.brands.edit', $brand) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.brands.destroy', $brand) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Delete brand?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No brands yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $brands->links() }}
@endsection
