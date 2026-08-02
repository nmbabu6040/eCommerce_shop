@extends('layouts.shop')
@section('title', 'My Wishlist')

@section('content')
    <div class="row">
        <div class="col-md-3">
            @include('shop.partials.dashboard-menu')
        </div>

        <div class="col-md-9">
            <h4 class="mb-4">My Wishlist</h4>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="row">
                @forelse ($wishlist as $item)
                    <div class="col-md-4 col-6 mb-4">
                        @include('shop.partials.product-card', ['product' => $item->product])
                    </div>
                @empty
                    <p>Your wishlist is empty.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
