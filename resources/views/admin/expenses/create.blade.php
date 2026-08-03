@extends('admin.layouts.app')
@section('title', 'Add Expense')

@section('content')
    <h3>Add Expense</h3>
    <form action="{{ route('admin.expenses.store') }}" method="POST" class="bg-white p-4 rounded">
        @csrf
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" placeholder="e.g. Facebook Ads, Stock Purchase" required>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-control" required>
                    <option value="inventory">Inventory / Stock Purchase</option>
                    <option value="marketing">Marketing / Ads</option>
                    <option value="salary">Salary</option>
                    <option value="rent">Rent</option>
                    <option value="utility">Utility Bills</option>
                    <option value="delivery">Delivery Cost</option>
                    <option value="other">Other</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Amount (৳)</label>
                <input type="number" step="0.01" name="amount" class="form-control" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="expense_date" class="form-control" value="{{ date('Y-m-d') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Note (optional)</label>
            <textarea name="note" class="form-control" rows="2"></textarea>
        </div>
        <button class="btn btn-primary">Save Expense</button>
    </form>
@endsection
