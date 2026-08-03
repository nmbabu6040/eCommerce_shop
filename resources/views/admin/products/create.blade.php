@extends('admin.layouts.app')
@section('title', 'Add Product')

@section('content')
    <h3>Add Product</h3>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data"
        class="bg-white p-4 rounded">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">-- Select Category --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Brand</label>
                <select name="brand_id" class="form-control">
                    <option value="">-- No Brand --</option>
                    @foreach (\App\Models\Brand::where('is_active', true)->get() as $brand)
                        <option value="{{ $brand->id }}" {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Tags</label>
            <select name="tags[]" class="form-control" multiple>
                @foreach (\App\Models\Tag::all() as $tag)
                    <option value="{{ $tag->id }}">{{ $tag->name }}</option>
                @endforeach
            </select>
            <small class="text-muted">Ctrl/Cmd chepe multiple select korte paro</small>
        </div>

        <div class="mb-3">
            <label class="form-label">Short Description</label>
            <input type="text" name="short_description" class="form-control" value="{{ old('short_description') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Full Description</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label">Cost Price (৳)</label>
                <input type="number" step="0.01" name="cost_price" class="form-control"
                    value="{{ old('cost_price') }}">
                <small class="text-muted">Your buying/production cost</small>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Selling Price (৳)</label>
                <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price') }}"
                    required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Discount Price (৳)</label>
                <input type="number" step="0.01" name="discount_price" class="form-control"
                    value="{{ old('discount_price') }}">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Stock Quantity</label>
                <input type="number" name="stock" class="form-control" value="{{ old('stock') }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">SKU (optional)</label>
            <input type="text" name="sku" class="form-control" value="{{ old('sku') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Thumbnail Image</label>
            <input type="file" name="thumbnail" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Additional Images (multiple)</label>
            <input type="file" name="images[]" class="form-control" multiple>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="is_featured" class="form-check-input" value="1">
            <label class="form-check-label">Featured Product</label>
        </div>

        <button class="btn btn-primary">Save Product</button>
    </form>
@endsection
