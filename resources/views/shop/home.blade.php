@extends('layouts.shop')
@section('title', \App\Models\Setting::get('site_name', 'MyShop'))
@section('meta_description', \App\Models\Setting::get('tagline', 'Shop the best products online at great prices.'))

@section('content')
    {{-- <div class="hero-banner mb-5">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1>Style That Speaks For You</h1>
                <p>Discover the latest collection at prices you'll love. Quality you can trust, delivered to your doorstep.
                </p>
                <a href="{{ route('products.index') }}" class="btn btn-light btn-lg">Shop Now</a>
            </div>
        </div>
    </div> --}}

    @if ($banners->isNotEmpty())
        <div id="heroCarousel" class="carousel slide mb-5" data-bs-ride="carousel">
            <div class="carousel-inner rounded" style="border-radius: 16px; overflow: hidden;">
                @foreach ($banners as $index => $banner)
                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                        <img src="{{ asset('storage/' . $banner->image) }}" class="d-block w-100"
                            style="height: 400px; object-fit: cover;">
                        <div class="carousel-caption d-none d-md-block text-start"
                            style="left: 5%; bottom: auto; top: 50%; transform: translateY(-50%); max-width: 500px;">
                            <h1 class="fw-bold">{{ $banner->title }}</h1>
                            @if ($banner->subtitle)
                                <p class="fs-5">{{ $banner->subtitle }}</p>
                            @endif
                            @if ($banner->button_text && $banner->button_url)
                                <a href="{{ $banner->button_url }}"
                                    class="btn btn-light btn-lg">{{ $banner->button_text }}</a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($banners->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            @endif
        </div>
    @else
        <div class="hero-banner mb-5">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1>Style That Speaks For You</h1>
                    <p>Discover the latest collection at prices you'll love.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-light btn-lg">Shop Now</a>
                </div>
            </div>
        </div>
    @endif

    <h3 class="mb-3 section-title">Shop by Category</h3>
    <div class="row mb-5">
        @foreach ($categories as $category)
            <div class="col-md-2 col-4 mb-3">
                <a href="{{ route('products.index', ['category' => $category->id]) }}"
                    class="text-decoration-none text-dark">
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
