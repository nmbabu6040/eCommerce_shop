@extends('admin.layouts.app')
@section('title', 'Return Request Details')

@section('content')
    <h3 class="mb-4">Return Request — Order #{{ $returnRequest->order->order_number }}</h3>

    <div class="row">
        <div class="col-md-7">
            <div class="card p-4 mb-4">
                <h5>Request Details</h5>
                <p><strong>Customer:</strong> {{ $returnRequest->user->name }} ({{ $returnRequest->user->email }})</p>
                <p><strong>Type:</strong> {{ ucfirst($returnRequest->type) }}</p>
                <p><strong>Reason:</strong> {{ $returnRequest->reason }}</p>
                <p><strong>Requested On:</strong> {{ $returnRequest->created_at->format('d M, Y h:i A') }}</p>
            </div>

            <div class="card p-4">
                <h5>Order Items</h5>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($returnRequest->order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>৳{{ number_format($item->price, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <p class="mb-0"><strong>Order Total:</strong> ৳{{ number_format($returnRequest->order->total, 2) }}</p>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card p-4">
                <h5>Update Request</h5>
                <form action="{{ route('admin.return-requests.update', $returnRequest) }}" method="POST">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control">
                            <option value="pending" {{ $returnRequest->status == 'pending' ? 'selected' : '' }}>Pending
                            </option>
                            <option value="approved" {{ $returnRequest->status == 'approved' ? 'selected' : '' }}>Approved
                            </option>
                            <option value="rejected" {{ $returnRequest->status == 'rejected' ? 'selected' : '' }}>Rejected
                            </option>
                            <option value="completed" {{ $returnRequest->status == 'completed' ? 'selected' : '' }}>
                                Completed (Refunded)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Admin Note (visible to customer)</label>
                        <textarea name="admin_note" class="form-control" rows="3">{{ $returnRequest->admin_note }}</textarea>
                    </div>
                    <button class="btn btn-primary w-100">Update Status</button>
                </form>
            </div>
        </div>
    </div>
@endsection
