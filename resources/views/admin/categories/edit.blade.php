@extends('admin.layouts.app')
@section('title', 'Edit Category')

@section('content')
    <h3>Edit Category</h3>

    <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data"
        class="bg-white p-4 rounded">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="{{ $category->name }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ $category->description }}</textarea>
        </div>
        <div class="mb-3">
            @if ($category->image)
                <img src="{{ asset('storage/' . $category->image) }}" width="80" class="d-block mb-2">
            @endif
            <label class="form-label">Change Image</label>
            <input type="file" name="image" class="form-control">
        </div>
        <button class="btn btn-primary">Update</button>
    </form>
@endsection
