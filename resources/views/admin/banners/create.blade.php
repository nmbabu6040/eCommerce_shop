@extends('admin.layouts.app')
@section('title', 'Add Banner')

@section('content')
    <h3>Add Banner</h3>
    <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded">
        @csrf
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Subtitle</label>
            <input type="text" name="subtitle" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Banner Image</label>
            <input type="file" name="image" class="form-control" required>
            <small class="text-muted">Recommended: 1600x500px</small>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Button Text</label>
                <input type="text" name="button_text" class="form-control" placeholder="e.g. Shop Now">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Button URL</label>
                <input type="text" name="button_url" class="form-control" placeholder="e.g. /products">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="0">
        </div>
        <div class="form-check mb-3">
            <input type="checkbox" name="is_active" class="form-check-input" value="1" checked>
            <label class="form-check-label">Active</label>
        </div>
        <button class="btn btn-primary">Save Banner</button>
    </form>
@endsection
