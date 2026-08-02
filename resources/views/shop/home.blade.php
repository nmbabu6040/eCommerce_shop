@extends('layouts.shop')
@section('title', 'Home')

@section('content')
    <div class="hero-banner mb-5">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1>Style That Speaks For You</h1>
                <p>Discover the latest collection at prices you'll love. Quality you can trust, delivered to your doorstep.
                </p>
                <a href="{{ route('products.index') }}" class="btn btn-light btn-lg">Shop Now</a>
            </div>
        </div>
    </div>

    <h3 class="mb-3 section-title">Shop by Category</h3>
    <div class="row mb-5">
        @foreach ($categories as $category)
            <div class="col-md-2 col-4 mb-3">
                <a href="{{ route('products.index', ['category' => $category->id]) }}" class="text-decoration-none text-dark">
                    <div class="card category-card h-100">
                        @if ($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" class="card-img-top"
                                style="height: 80px; object-fit: cover;">
                        @else
                            <div style="height: 80px; background: #f0f0f0;"
                                class="d-flex align-items-center justify-content-center">
                                <i class="bi bi-box-seam fs-3 text-muted"></i>
                            </div>
                        @endif
                        <div class="card-body p-2">
                            <small>{{ $category->name }}</small>
                            <br><small class="text-muted">({{ $category->products_count }})</small>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <h3 class="mb-3 section-title">Featured Products</h3>
    <div class="row mb-5">
        @forelse ($featuredProducts as $product)
            <div class="col-md-3 col-6 mb-4">
                @include('shop.partials.product-card', ['product' => $product])
            </div>
        @empty
            <p>No featured products yet.</p>
        @endforelse
    </div>

    <h3 class="mb-3 section-title">Latest Products</h3>
    <div class="row">
        @forelse ($latestProducts as $product)
            <div class="col-md-3 col-6 mb-4">
                @include('shop.partials.product-card', ['product' => $product])
            </div>
        @empty
            <p>No products yet.</p>
        @endforelse
    </div>


    <h3 class="mb-3 mt-5 section-title">🔥 Trending Products</h3>
    <div class="row mb-5">
        @forelse ($trendingProducts as $product)
            <div class="col-md-3 col-6 mb-4">
                @include('shop.partials.product-card', ['product' => $product])
            </div>
        @empty
            <p>No trending products yet.</p>
        @endforelse
    </div>

    <h3 class="mb-3 section-title">⭐ Best Selling Products</h3>
    <div class="row mb-5">
        @forelse ($bestSellingProducts as $product)
            <div class="col-md-3 col-6 mb-4">
                @include('shop.partials.product-card', ['product' => $product])
            </div>
        @empty
            <p>No sales data yet.</p>
        @endforelse
    </div>

    <h3 class="mb-3 section-title">💰 Best Deals</h3>
    <div class="row mb-5">
        @forelse ($bestDealProducts as $product)
            <div class="col-md-3 col-6 mb-4">
                @include('shop.partials.product-card', ['product' => $product])
            </div>
        @empty
            <p>No deals available right now.</p>
        @endforelse
    </div>
@endsection
