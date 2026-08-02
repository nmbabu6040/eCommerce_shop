<div class="card product-card h-100 position-relative">
    @auth
        <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST" class="position-absolute top-0 end-0 m-2"
            style="z-index: 10;">
            @csrf
            <button class="wishlist-btn" title="Add to Wishlist">
                <i
                    class="bi bi-heart{{ auth()->user()->wishlist->contains('product_id', $product->id) ? '-fill text-danger' : '' }}"></i>
            </button>
        </form>
        <form action="{{ route('compare.add', $product->id) }}" method="POST" class="position-absolute top-0 start-0 m-2"
            style="z-index: 10;">
            @csrf
            <button class="compare-btn" title="Compare">
                <i class="bi bi-arrow-left-right"></i>
            </button>
        </form>
    @endauth

    <div class="card-img-wrap">
        <a href="{{ route('products.show', $product->slug) }}">
            <img src="{{ asset('storage/' . $product->thumbnail) }}" class="card-img-top w-100">
        </a>
    </div>

    <div class="card-body">
        @if ($product->tags->isNotEmpty())
            <div class="mb-1">
                @foreach ($product->tags->take(2) as $tag)
                    <span class="badge bg-info text-white">{{ $tag->name }}</span>
                @endforeach
            </div>
        @endif

        <h6 class="card-title mb-1">
            <a href="{{ route('products.show', $product->slug) }}" class="text-decoration-none">
                {{ Str::limit($product->name, 40) }}
            </a>
        </h6>

        @if ($product->reviews->count() > 0)
            <p class="mb-1 small text-warning">
                @for ($i = 1; $i <= 5; $i++)
                    <i class="bi bi-star{{ $i <= round($product->average_rating) ? '-fill' : '' }}"></i>
                @endfor
                <span class="text-muted">({{ $product->reviews->count() }})</span>
            </p>
        @endif

        <p class="mb-2">
            @if ($product->discount_price)
                <span class="price-pill"><span
                        class="old-price">৳{{ $product->price }}</span>৳{{ $product->discount_price }}</span>
            @else
                <span class="price-pill">৳{{ $product->price }}</span>
            @endif
        </p>

        <a href="{{ route('products.show', $product->slug) }}" class="btn btn-sm btn-primary w-100">View Product</a>
    </div>
</div>
