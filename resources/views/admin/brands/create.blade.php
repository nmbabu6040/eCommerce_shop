@extends('admin.layouts.app')
@section('title', 'Add Brand')

@section('content')
    <h3>Add Brand</h3>
    <form action="{{ route('admin.brands.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded">
        @csrf
        <div class="mb-3">
            <label class="form-label">Brand Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Logo</label>
            <input type="file" name="logo" class="form-control">
        </div>
        <button class="btn btn-primary">Save Brand</button>
    </form>
@endsection
