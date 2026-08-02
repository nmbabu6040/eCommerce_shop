@extends('layouts.shop')
@section('title', 'Payment Failed')

@section('content')
    <div class="text-center py-5">
        <i class="bi bi-x-circle-fill text-danger" style="font-size: 4rem;"></i>
        <h2 class="mt-3">Payment Failed</h2>
        <p class="text-muted">{{ session('error') ?? 'Something went wrong with your payment.' }}</p>
        <a href="{{ route('cart.index') }}" class="btn btn-primary mt-3">Back to Cart</a>
    </div>
@endsection
