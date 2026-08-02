@extends('admin.layouts.app')
@section('title', 'Edit Coupon')

@section('content')
    <h3>Edit Coupon</h3>

    <form action="{{ route('admin.coupons.update', $coupon) }}" method="POST" class="bg-white p-4 rounded">
        @csrf @method('PUT')
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Coupon Code</label>
                <input type="text" name="code" class="form-control" value="{{ $coupon->code }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Type</label>
                <select name="type" class="form-control" required>
                    <option value="fixed" {{ $coupon->type == 'fixed' ? 'selected' : '' }}>Fixed Amount (৳)</option>
                    <option value="percentage" {{ $coupon->type == 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Value</label>
                <input type="number" step="0.01" name="value" class="form-control" value="{{ $coupon->value }}"
                    required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Min Order Amount</label>
                <input type="number" step="0.01" name="min_order_amount" class="form-control"
                    value="{{ $coupon->min_order_amount }}">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Max Discount (for %)</label>
                <input type="number" step="0.01" name="max_discount" class="form-control"
                    value="{{ $coupon->max_discount }}">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Usage Limit</label>
                <input type="number" name="usage_limit" class="form-control" value="{{ $coupon->usage_limit }}"
                    placeholder="Leave empty for unlimited">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Expires At</label>
                <input type="date" name="expires_at" class="form-control"
                    value="{{ $coupon->expires_at?->format('Y-m-d') }}">
            </div>
        </div>
        <div class="form-check mb-3">
            <input type="checkbox" name="is_active" class="form-check-input" value="1"
                {{ $coupon->is_active ? 'checked' : '' }}>
            <label class="form-check-label">Active</label>
        </div>
        <button class="btn btn-primary">Update Coupon</button>
    </form>
@endsection
