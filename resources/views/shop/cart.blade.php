@extends('layouts.shop')
@section('title', 'Shopping Cart')

@section('content')
    <h3 class="mb-4">Shopping Cart</h3>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($cartItems->isEmpty())
        <p>Your cart is empty. <a href="{{ route('products.index') }}">Continue shopping</a></p>
    @else
        <table class="table bg-white">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach ($cartItems as $item)
                    @php
                        $subtotal = $item->price * $item->quantity;
                        $total += $subtotal;
                    @endphp
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ asset('storage/' . $item->product->thumbnail) }}" width="50">
                                {{ $item->product->name }}
                            </div>
                        </td>
                        <td>৳{{ $item->price }}</td>
                        <td>
                            <form action="{{ route('cart.update', $item) }}" method="POST" class="d-flex gap-1">
                                @csrf @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                    max="{{ $item->product->stock }}" class="form-control form-control-sm"
                                    style="width: 70px;">
                                <button class="btn btn-sm btn-secondary">Update</button>
                            </form>
                        </td>
                        <td>৳{{ number_format($subtotal, 2) }}</td>
                        <td>
                            <form action="{{ route('cart.remove', $item) }}" method="POST"
                                onsubmit="return confirm('Remove this item?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Remove</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-end">
            <h5>Total: ৳{{ number_format($total, 2) }}</h5>
            <a href="{{ route('checkout.index') }}" class="btn btn-success btn-lg">Proceed to Checkout</a>
        </div>
    @endif
@endsection
