@extends('admin.layouts.app')
@section('title', 'Edit Product')

@section('content')
    <h3>Edit Product</h3>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data"
        class="bg-white p-4 rounded">
        @csrf @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Product Name</label>
                <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">-- Select Category --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Brand</label>
                <select name="brand_id" class="form-control">
                    <option value="">-- No Brand --</option>
                    @foreach (\App\Models\Brand::where('is_active', true)->get() as $brand)
                        <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">SKU</label>
                <input type="text" name="sku" class="form-control" value="{{ $product->sku }}">
            </div>


        </div>



        <div class="row">
            <div class="col-md-12 mb-3">
                <label class="form-label">Short Description</label>
                <input type="text" name="short_description" class="form-control"
                    value="{{ $product->short_description }}">
            </div>

            <div class="col-md-12 mb-3">
                <label class="form-label">Full Description</label>
                <textarea name="description" class="form-control" rows="4">{{ $product->description }}</textarea>
            </div>
        </div>

        <div class="row">
            <div class="col-md-3 mb-3">
                <label class="form-label">Cost Price (৳)</label>
                <input type="number" step="0.01" name="cost_price" class="form-control"
                    value="{{ $product->cost_price }}">
                <small class="text-muted">Your buying/production cost</small>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Selling Price (৳)</label>
                <input type="number" step="0.01" name="price" class="form-control" value="{{ $product->price }}"
                    required>
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Discount Price (৳)</label>
                <input type="number" step="0.01" name="discount_price" class="form-control"
                    value="{{ $product->discount_price }}">
            </div>
            <div class="col-md-3 mb-3">
                <label class="form-label">Stock Quantity</label>
                <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tags</label>
                <select name="tags[]" class="form-control" multiple>
                    @foreach (\App\Models\Tag::all() as $tag)
                        <option value="{{ $tag->id }}" {{ $product->tags->contains($tag->id) ? 'selected' : '' }}>
                            {{ $tag->name }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">Ctrl/Cmd chepe multiple select korte paro</small>
            </div>

            <div class="col-md-6 mb-3">
                <img src="{{ asset('storage/' . $product->thumbnail) }}" width="80" class="d-block mb-2">
                <label class="form-label">Change Thumbnail (optional)</label>
                <input type="file" name="thumbnail" class="form-control">
            </div>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="is_featured" class="form-check-input" value="1"
                {{ $product->is_featured ? 'checked' : '' }}>
            <label class="form-check-label">Featured Product</label>
        </div>

        <button class="btn btn-primary">Update Product</button>
    </form>

    <hr class="my-4">

    <div class="card p-4">
        <h5>Product Variants (Size / Color)</h5>

        <table class="table">
            <thead>
                <tr>
                    <th>Size</th>
                    <th>Color</th>
                    <th>Price Adj.</th>
                    <th>Stock</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($product->variants as $variant)
                    <tr>
                        <td>{{ $variant->size ?? '-' }}</td>
                        <td>
                            @if ($variant->color_code)
                                <span
                                    style="display:inline-block;width:15px;height:15px;background:{{ $variant->color_code }};border-radius:50%;"></span>
                            @endif
                            {{ $variant->color ?? '-' }}
                        </td>
                        <td>৳{{ $variant->price_adjustment }}</td>
                        <td>{{ $variant->stock }}</td>
                        <td>
                            <form action="{{ route('admin.products.variants.destroy', $variant) }}" method="POST"
                                onsubmit="return confirm('Delete variant?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <form action="{{ route('admin.products.variants.store', $product) }}" method="POST" class="row g-2">
            @csrf
            <div class="col-md-2">
                <input type="text" name="size" class="form-control" placeholder="Size (e.g. M)">
            </div>
            <div class="col-md-2">
                <input type="text" name="color" class="form-control" placeholder="Color (e.g. Red)">
            </div>
            <div class="col-md-2">
                <input type="color" name="color_code" class="form-control form-control-color">
            </div>
            <div class="col-md-2">
                <input type="number" step="0.01" name="price_adjustment" class="form-control"
                    placeholder="Price +/-">
            </div>
            <div class="col-md-2">
                <input type="number" name="stock" class="form-control" placeholder="Stock" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Add Variant</button>
            </div>
        </form>
    </div>
@endsection
