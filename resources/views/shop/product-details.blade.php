@extends('layouts.shop')

@section('title', $product->name)
@section('meta_description', Str::limit(strip_tags($product->short_description ?? $product->description), 155))
@section('meta_keywords', $product->name . ', ' . $product->category->name . ($product->brand ? ', ' .
    $product->brand->name : ''))
@section('og_title', $product->name)
@section('og_image', asset('storage/' . $product->thumbnail))

@section('schema')
    <script type="application/ld+json">
{
    "@@context": "https://schema.org/",
    "@@type": "Product",
    "name": {!! json_encode($product->name) !!},
    "image": "{{ asset('storage/' . $product->thumbnail) }}",
    "description": {!! json_encode(strip_tags($product->short_description ?? '')) !!},
    @if ($product->brand)
    "brand": {
        "@@type": "Brand",
        "name": {!! json_encode($product->brand->name) !!}
    },
    @endif
    "offers": {
        "@@type": "Offer",
        "url": "{{ url()->current() }}",
        "priceCurrency": "BDT",
        "price": "{{ $product->discount_price ?? $product->price }}",
        "availability": "{{ $product->stock > 0 ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock' }}"
    }
    @if ($product->reviews->count() > 0)
    ,"aggregateRating": {
        "@@type": "AggregateRating",
        "ratingValue": "{{ number_format($product->average_rating, 1) }}",
        "reviewCount": "{{ $product->reviews->count() }}"
    }
    @endif
}
</script>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-5">
            <img src="{{ asset('storage/' . $product->thumbnail) }}" class="img-fluid rounded mb-3">
            <div class="d-flex gap-2">
                @foreach ($product->images as $image)
                    <img src="{{ asset('storage/' . $image->image_path) }}" width="70" class="rounded">
                @endforeach
            </div>
        </div>

        <div class="col-md-7">
            <h3>{{ $product->name }}</h3>

            <div class="d-flex align-items-center gap-3 mb-2">
                @if ($product->brand)
                    <span class="text-muted">Brand: <strong>{{ $product->brand->name }}</strong></span>
                @endif

                @if ($product->reviews->count() > 0)
                    <span class="text-warning">
                        @for ($i = 1; $i <= 5; $i++)
                            <i class="bi bi-star{{ $i <= round($product->average_rating) ? '-fill' : '' }}"></i>
                        @endfor
                        <span class="text-muted small">({{ number_format($product->average_rating, 1) }},
                            {{ $product->reviews->count() }} reviews)</span>
                    </span>
                @else
                    <span class="text-muted small">No reviews yet</span>
                @endif
            </div>
            <p class="text-muted">{{ $product->category->name }}</p>

            <h4>
                @if ($product->discount_price)
                    <span class="text-decoration-line-through text-muted">৳{{ $product->price }}</span>
                    <span class="text-danger">৳{{ $product->discount_price }}</span>
                @else
                    ৳{{ $product->price }}
                @endif
            </h4>

            <p>{{ $product->short_description }}</p>

            <p>
                @if ($product->stock > 0)
                    <span class="badge bg-success">In Stock ({{ $product->stock }})</span>
                @else
                    <span class="badge bg-danger">Out of Stock</span>
                @endif
            </p>

            @if ($product->variants->isNotEmpty())
                <div class="mb-3">
                    @if ($product->availableSizes()->isNotEmpty())
                        <label class="form-label d-block">Size</label>
                        <div class="btn-group mb-2" role="group">
                            @foreach ($product->availableSizes() as $size)
                                <input type="radio" class="btn-check" name="size_option" id="size{{ $size }}"
                                    value="{{ $size }}" form="addToCartForm">
                                <label class="btn btn-outline-secondary btn-sm"
                                    for="size{{ $size }}">{{ $size }}</label>
                            @endforeach
                        </div>
                    @endif

                    @if ($product->availableColors()->isNotEmpty())
                        <label class="form-label d-block">Color</label>
                        <div class="d-flex gap-2 mb-2">
                            @foreach ($product->availableColors() as $color)
                                <label>
                                    <input type="radio" class="btn-check" name="color_option" value="{{ $color->color }}"
                                        form="addToCartForm">
                                    <span class="btn btn-outline-secondary btn-sm d-flex align-items-center gap-1">
                                        @if ($color->color_code)
                                            <span
                                                style="display:inline-block;width:12px;height:12px;background:{{ $color->color_code }};border-radius:50%;"></span>
                                        @endif
                                        {{ $color->color }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-flex gap-2 mb-4"
                id="addToCartForm">
                @csrf
                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                    class="form-control" style="width: 100px;">
                <button class="btn btn-primary" {{ $product->stock == 0 ? 'disabled' : '' }}>Add to Cart</button>
            </form>

            <h5>Description</h5>
            <p>{{ $product->description }}</p>
        </div>
    </div>

    <hr class="my-5">

    <h4>Customer Reviews
        @if ($product->reviews->count() > 0)
            <span class="text-warning">
                @for ($i = 1; $i <= 5; $i++)
                    <i class="bi bi-star{{ $i <= round($product->average_rating) ? '-fill' : '' }}"></i>
                @endfor
            </span>
            <small class="text-muted">({{ number_format($product->average_rating, 1) }} out of 5,
                {{ $product->reviews->count() }} reviews)</small>
        @endif
    </h4>

    @if (session('success'))
        <div class="alert alert-success mt-2">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger mt-2">{{ session('error') }}</div>
    @endif

    <div class="row mt-3">
        <div class="col-md-8">
            @forelse ($product->reviews as $review)
                <div class="card p-3 mb-2">
                    <div class="d-flex justify-content-between">
                        <strong>{{ $review->user->name }}</strong>
                        <span class="text-warning">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                            @endfor
                        </span>
                    </div>
                    <p class="mb-1 text-muted small">{{ $review->created_at->diffForHumans() }}</p>
                    <p class="mb-0">{{ $review->comment }}</p>

                    @auth
                        @if ($review->user_id === auth()->id())
                            <form action="{{ route('reviews.destroy', $review) }}" method="POST" class="mt-2"
                                onsubmit="return confirm('Delete your review?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        @endif
                    @endauth
                </div>
            @empty
                <p class="text-muted">No reviews yet. Be the first to review this product!</p>
            @endforelse
        </div>

        <div class="col-md-4">
            @auth
                <div class="card p-3">
                    <h6>Write a Review</h6>
                    <form action="{{ route('reviews.store', $product) }}" method="POST">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label">Rating</label>
                            <select name="rating" class="form-control" required>
                                <option value="5">5 - Excellent</option>
                                <option value="4">4 - Good</option>
                                <option value="3">3 - Average</option>
                                <option value="2">2 - Poor</option>
                                <option value="1">1 - Terrible</option>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Comment</label>
                            <textarea name="comment" class="form-control" rows="3"></textarea>
                        </div>
                        <button class="btn btn-primary btn-sm w-100">Submit Review</button>
                    </form>
                </div>
            @else
                <p><a href="{{ route('login') }}">Login</a> to write a review.</p>
            @endauth
        </div>
    </div>

    <h4>You May Also Like</h4>
    <div class="row">
        @foreach ($relatedProducts as $related)
            <div class="col-md-3 col-6 mb-4">
                @include('shop.partials.product-card', ['product' => $related])
            </div>
        @endforeach
    </div>
@endsection
