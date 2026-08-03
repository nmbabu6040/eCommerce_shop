@extends('admin.layouts.app')
@section('title', 'Edit Expense')

@section('content')
    <h3>Edit Expense</h3>
    <form action="{{ route('admin.expenses.update', $expense) }}" method="POST" class="bg-white p-4 rounded">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="{{ $expense->title }}" required>
        </div>
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Category</label>
                <select name="category" class="form-control" required>
                    @foreach (['inventory' => 'Inventory / Stock Purchase', 'marketing' => 'Marketing / Ads', 'salary' => 'Salary', 'rent' => 'Rent', 'utility' => 'Utility Bills', 'delivery' => 'Delivery Cost', 'other' => 'Other'] as $key => $label)
                        <option value="{{ $key }}" {{ $expense->category == $key ? 'selected' : '' }}>
                            {{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Amount (৳)</label>
                <input type="number" step="0.01" name="amount" class="form-control" value="{{ $expense->amount }}"
                    required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="expense_date" class="form-control"
                value="{{ $expense->expense_date->format('Y-m-d') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Note (optional)</label>
            <textarea name="note" class="form-control" rows="2">{{ $expense->note }}</textarea>
        </div>
        <button class="btn btn-primary">Update Expense</button>
    </form>
@endsection
