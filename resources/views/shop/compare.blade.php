@extends('layouts.shop')
@section('title', 'Compare Products')

@section('content')
    <h4 class="mb-4">Compare Products</h4>

    @if ($products->isEmpty())
        <p>No products added to compare. <a href="{{ route('products.index') }}">Browse products</a></p>
    @else
        <div class="table-responsive">
            <table class="table table-bordered bg-white">
                <tr>
                    <th style="width: 150px;">Image</th>
                    @foreach ($products as $product)
                        <td class="text-center">
                            <img src="{{ asset('storage/' . $product->thumbnail) }}" width="100">
                            <form action="{{ route('compare.remove', $product) }}" method="POST" class="mt-1">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Remove</button>
                            </form>
                        </td>
                    @endforeach
                </tr>
                <tr>
                    <th>Name</th>
                    @foreach ($products as $product)
                        <td>{{ $product->name }}</td>
                    @endforeach
                </tr>
                <tr>
                    <th>Category</th>
                    @foreach ($products as $product)
                        <td>{{ $product->category->name }}</td>
                    @endforeach
                </tr>
                <tr>
                    <th>Price</th>
                    @foreach ($products as $product)
                        <td>৳{{ $product->final_price }}</td>
                    @endforeach
                </tr>
                <tr>
                    <th>Stock</th>
                    @foreach ($products as $product)
                        <td>{{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <th>Rating</th>
                    @foreach ($products as $product)
                        <td>{{ number_format($product->average_rating, 1) }} / 5</td>
                    @endforeach
                </tr>
                <tr>
                    <th>Description</th>
                    @foreach ($products as $product)
                        <td>{{ Str::limit($product->short_description, 100) }}</td>
                    @endforeach
                </tr>
                <tr>
                    <th></th>
                    @foreach ($products as $product)
                        <td><a href="{{ route('products.show', $product->slug) }}" class="btn btn-sm btn-primary">View</a>
                        </td>
                    @endforeach
                </tr>
            </table>
        </div>
    @endif
@endsection
