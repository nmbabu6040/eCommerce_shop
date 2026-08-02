@extends('admin.layouts.app')
@section('title', 'Add Coupon')

@section('content')
    <h3>Add Coupon</h3>

    <form action="{{ route('admin.coupons.store') }}" method="POST" class="bg-white p-4 rounded">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Coupon Code</label>
                <input type="text" name="code" class="form-control" placeholder="e.g. SAVE20" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Type</label>
                <select name="type" class="form-control" required>
                    <option value="fixed">Fixed Amount (৳)</option>
                    <option value="percentage">Percentage (%)</option>
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Value</label>
                <input type="number" step="0.01" name="value" class="form-control" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Min Order Amount</label>
                <input type="number" step="0.01" name="min_order_amount" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Max Discount (for %)</label>
                <input type="number" step="0.01" name="max_discount" class="form-control">
            </div>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Usage Limit</label>
                <input type="number" name="usage_limit" class="form-control" placeholder="Leave empty for unlimited">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Expires At</label>
                <input type="date" name="expires_at" class="form-control">
            </div>
        </div>
        <div class="form-check mb-3">
            <input type="checkbox" name="is_active" class="form-check-input" value="1" checked>
            <label class="form-check-label">Active</label>
        </div>
        <button class="btn btn-primary">Save Coupon</button>
    </form>
@endsection
