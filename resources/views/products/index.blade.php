@extends('layouts.app')

@section('content')
<h2>My Products</h2>
<a href="{{ route('products.create') }}" class="btn btn-primary mb-3">Add Product</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Code</th><th>Name</th><th>Price</th><th>Status</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
        <tr>
            <td>{{ $product->product_code }}</td>
            <td>{{ $product->name }}</td>
            <td>${{ $product->price }}</td>
            <td>{{ ucfirst($product->status) }}</td>
            <td>
                <a href="{{ route('products.edit',$product) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('products.destroy',$product) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this product?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
