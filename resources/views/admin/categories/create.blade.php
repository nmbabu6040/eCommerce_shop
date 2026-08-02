@extends('admin.layouts.app')
@section('title', 'Add Category')

@section('content')
    <h3>Add Category</h3>

    <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data"
        class="bg-white p-4 rounded">
        @csrf
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control">
        </div>
        <button class="btn btn-primary">Save</button>
    </form>
@endsection
