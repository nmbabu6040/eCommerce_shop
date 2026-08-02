@extends('layouts.shop')
@section('title', 'My Addresses')

@section('content')
    <div class="row">
        <div class="col-md-3">
            @include('shop.partials.dashboard-menu')
        </div>

        <div class="col-md-9">
            <h4 class="mb-4">My Addresses</h4>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="row mb-4">
                @forelse ($addresses as $address)
                    <div class="col-md-6 mb-3">
                        <div class="card p-3">
                            <p class="mb-1"><strong>{{ $address->recipient_name }}</strong>
                                {{ $address->is_default ? '(Default)' : '' }}</p>
                            <p class="mb-1">{{ $address->phone }}</p>
                            <p class="mb-2">{{ $address->address_line }}, {{ $address->city }}</p>
                            <div class="d-flex gap-2">
                                @if (!$address->is_default)
                                    <form action="{{ route('addresses.default', $address) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <button class="btn btn-sm btn-outline-primary">Set Default</button>
                                    </form>
                                @endif
                                <form action="{{ route('addresses.destroy', $address) }}" method="POST"
                                    onsubmit="return confirm('Delete this address?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p>No saved addresses yet.</p>
                @endforelse
            </div>

            <div class="card p-4">
                <h5>Add New Address</h5>
                <form action="{{ route('addresses.store') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Recipient Name</label>
                            <input type="text" name="recipient_name" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <textarea name="address_line" class="form-control" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" required>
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
                    <button class="btn btn-primary">Save Address</button>
                </form>
            </div>
        </div>
    </div>
@endsection
