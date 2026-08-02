@extends('admin.layouts.app')
@section('title', 'Edit Brand')

@section('content')
    <h3>Edit Brand</h3>
    <form action="{{ route('admin.brands.update', $brand) }}" method="POST" enctype="multipart/form-data"
        class="bg-white p-4 rounded">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Brand Name</label>
            <input type="text" name="name" class="form-control" value="{{ $brand->name }}" required>
        </div>
        <div class="mb-3">
            @if ($brand->logo)
                <img src="{{ asset('storage/' . $brand->logo) }}" width="60" class="d-block mb-2">
            @endif
            <label class="form-label">Change Logo</label>
            <input type="file" name="logo" class="form-control">
        </div>
        <button class="btn btn-primary">Update Brand</button>
    </form>
@endsection
