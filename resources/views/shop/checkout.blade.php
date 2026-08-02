@extends('layouts.shop')
@section('title', 'Checkout')

@section('content')
    <h3 class="mb-4">Checkout</h3>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @php
        $couponCode = session('applied_coupon');
        $discount = 0;
        if ($couponCode) {
            $coupon = \App\Models\Coupon::where('code', $couponCode)->first();
            if ($coupon && $coupon->isValid($total)) {
                $discount = $coupon->calculateDiscount($total);
            }
        }
        $shippingCost = (float) \App\Models\Setting::get('shipping_cost', 60);
        $freeShippingThreshold = \App\Models\Setting::get('free_shipping_threshold');
        if ($freeShippingThreshold && $total >= $freeShippingThreshold) {
            $shippingCost = 0;
        }
        $grandTotal = $total - $discount + $shippingCost;
    @endphp

    <form action="{{ route('checkout.place-order') }}" method="POST" id="place-order-form">
        @csrf

        <div class="row">
            <div class="col-md-7">
                <div class="card p-4 mb-4">
                    <h5>Shipping Address</h5>

                    @if ($addresses->isNotEmpty())
                        @foreach ($addresses as $address)
                            <div class="form-check mb-2 border rounded p-2">
                                <input class="form-check-input" type="radio" name="address_id" value="{{ $address->id }}"
                                    id="addr{{ $address->id }}" {{ $loop->first ? 'checked' : '' }}>
                                <label class="form-check-label" for="addr{{ $address->id }}">
                                    <strong>{{ $address->recipient_name }}</strong> — {{ $address->phone }}<br>
                                    {{ $address->address_line }}, {{ $address->city }}
                                </label>
                            </div>
                        @endforeach
                        <hr>
                        <p class="text-muted">অথবা নতুন address দাও:</p>
                    @endif

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Recipient Name</label>
                            <input type="text" name="recipient_name" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address_line" class="form-control"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">District</label>
                            <input type="text" name="district" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Postal Code</label>
                            <input type="text" name="postal_code" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="card p-4">
                    <h5>Payment Method</h5>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="payment_method" value="cod" id="cod"
                            checked>
                        <label class="form-check-label" for="cod">Cash on Delivery</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" value="sslcommerz"
                            id="online">
                        <label class="form-check-label" for="online">Online Payment (bKash/Card/Nagad via
                            SSLCommerz)</label>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card p-4">
                    <h5>Order Summary</h5>
                    @foreach ($cartItems as $item)
                        <div class="d-flex justify-content-between mb-2">
                            <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                            <span>৳{{ number_format($item->price * $item->quantity, 2) }}</span>
                        </div>
                    @endforeach
                    <hr>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>৳{{ number_format($total, 2) }}</span>
                    </div>

                    @if ($discount > 0)
                        <div class="d-flex justify-content-between mb-2 text-success">
                            <span>Discount ({{ $couponCode }})</span>
                            <span>-৳{{ number_format($discount, 2) }}</span>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <span>৳{{ number_format($shippingCost, 2) }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5 mb-3">
                        <span>Total</span>
                        <span>৳{{ number_format($grandTotal, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <div class="row">
        <div class="col-md-5 offset-md-7">
            <div class="card p-3 mt-3">
                <form action="{{ route('checkout.apply-coupon') }}" method="POST" class="d-flex gap-2">
                    @csrf
                    <input type="text" name="coupon_code" class="form-control form-control-sm" placeholder="Coupon code"
                        value="{{ session('applied_coupon') }}">
                    <button class="btn btn-sm btn-outline-primary">Apply</button>
                </form>
                @if (session('applied_coupon'))
                    <p class="text-success small mb-0 mt-2">Coupon "{{ session('applied_coupon') }}" applied!</p>
                @endif

                <button type="submit" form="place-order-form" class="btn btn-success btn-lg mt-3 w-100">Place
                    Order</button>
            </div>
        </div>
    </div>
@endsection
