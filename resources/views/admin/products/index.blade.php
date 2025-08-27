@extends('layouts.app')

@section('content')
<h2>Pending Products</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Vendor</th><th>Product</th><th>Price</th><th>Status</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($products as $product)
        <tr>
            <td>{{ $product->vendor->name }}</td>
            <td>{{ $product->name }}</td>
            <td>${{ $product->price }}</td>
            <td>{{ ucfirst($product->status) }}</td>
            <td>
                <form action="{{ route('admin.products.approve',$product->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-success">Approve</button>
                </form>
                <form action="{{ route('admin.products.reject',$product->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-danger">Reject</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
