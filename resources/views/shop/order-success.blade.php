@extends('layouts.shop')
@section('title', 'Order Confirmed')

@section('content')
    <div class="text-center py-5">
        <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
        <h2 class="mt-3">Order Placed Successfully!</h2>
        <p class="text-muted">Your order number is <strong>{{ $order->order_number }}</strong></p>

        <div class="card mx-auto mt-4 p-4" style="max-width: 500px;">
            <table class="table">
                @foreach ($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }} × {{ $item->quantity }}</td>
                        <td class="text-end">৳{{ number_format($item->price * $item->quantity, 2) }}</td>
                    </tr>
                @endforeach
                <tr class="fw-bold">
                    <td>Total</td>
                    <td class="text-end">৳{{ number_format($order->total, 2) }}</td>
                </tr>
            </table>
        </div>

        <a href="{{ route('products.index') }}" class="btn btn-primary mt-4">Continue Shopping</a>
    </div>
@endsection
