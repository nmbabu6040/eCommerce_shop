@extends('admin.layouts.app')
@section('title', 'Expenses')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Expenses</h3>
        <a href="{{ route('admin.expenses.create') }}" class="btn btn-primary">+ Add Expense</a>
    </div>

    <div class="stat-card stat-pink mb-4" style="max-width: 300px;">
        <i class="bi bi-wallet2"></i>
        <h4>৳{{ number_format($totalExpense, 2) }}</h4>
        <p>Total Expense (Filtered)</p>
    </div>

    <form method="GET" class="d-flex gap-2 mb-3 flex-wrap">
        <select name="category" class="form-control" style="max-width: 180px;">
            <option value="">All Categories</option>
            @foreach (['inventory', 'marketing', 'salary', 'rent', 'utility', 'delivery', 'other'] as $cat)
                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}
                </option>
            @endforeach
        </select>
        <input type="date" name="start_date" class="form-control" style="max-width: 180px;"
            value="{{ request('start_date') }}">
        <input type="date" name="end_date" class="form-control" style="max-width: 180px;"
            value="{{ request('end_date') }}">
        <button class="btn btn-primary">Filter</button>
    </form>

    <table class="table table-bordered bg-white">
        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Amount</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($expenses as $expense)
                <tr>
                    <td>{{ $expense->title }}</td>
                    <td><span class="badge bg-secondary">{{ ucfirst($expense->category) }}</span></td>
                    <td>৳{{ number_format($expense->amount, 2) }}</td>
                    <td>{{ $expense->expense_date->format('d M, Y') }}</td>
                    <td>
                        <a href="{{ route('admin.expenses.edit', $expense) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.expenses.destroy', $expense) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Delete expense?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No expenses recorded.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    {{ $expenses->links() }}
@endsection
