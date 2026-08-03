@extends('admin.layouts.app')
@section('title', 'Edit Banner')

@section('content')
    <h3>Edit Banner</h3>
    <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data"
        class="bg-white p-4 rounded">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ $banner->title }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Subtitle</label>
            <input type="text" name="subtitle" class="form-control" value="{{ $banner->subtitle }}">
        </div>
        <div class="mb-3">
            <img src="{{ asset('storage/' . $banner->image) }}" width="150" class="d-block mb-2">
            <label class="form-label">Change Image</label>
            <input type="file" name="image" class="form-control">
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Button Text</label>
                <input type="text" name="button_text" class="form-control" value="{{ $banner->button_text }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Button URL</label>
                <input type="text" name="button_url" class="form-control" value="{{ $banner->button_url }}">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Sort Order</label>
            <input type="number" name="sort_order" class="form-control" value="{{ $banner->sort_order }}">
        </div>
        <div class="form-check mb-3">
            <input type="checkbox" name="is_active" class="form-check-input" value="1"
                {{ $banner->is_active ? 'checked' : '' }}>
            <label class="form-check-label">Active</label>
        </div>
        <button class="btn btn-primary">Update Banner</button>
    </form>
@endsection
