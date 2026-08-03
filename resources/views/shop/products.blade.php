@extends('layouts.shop')
@section('title', request('search') ? 'Search: ' . request('search') : 'All Products')
@section('meta_description', 'Browse our full collection of products at the best prices.')

@section('content')
    <div class="row">
        <div class="col-md-3">
            <div class="card p-3">
                <h6>Filter</h6>
                <form method="GET" action="{{ route('products.index') }}">
                    <div class="mb-3">
                        <label class="form-label">Search</label>
                        <input type="text" name="search" class="form-control" value="{{ request('search') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-control">
                            <option value="">All</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Min Price</label>
                        <input type="number" name="min_price" class="form-control" value="{{ request('min_price') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Max Price</label>
                        <input type="number" name="max_price" class="form-control" value="{{ request('max_price') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sort By</label>
                        <select name="sort" class="form-control">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to
                                High</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High
                                to Low</option>
                        </select>
                    </div>
                    <button class="btn btn-primary w-100">Apply</button>
                </form>
            </div>
        </div>

        <div class="col-md-9">
            <div class="row">
                @forelse ($products as $product)
                    <div class="col-md-4 col-6 mb-4">
                        @include('shop.partials.product-card', ['product' => $product])
                    </div>
                @empty
                    <p>No products found.</p>
                @endforelse
            </div>
            {{ $products->links() }}
        </div>
    </div>
@endsection
