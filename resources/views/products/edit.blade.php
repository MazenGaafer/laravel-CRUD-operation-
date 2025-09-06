@extends('layout')
@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Edit Product</h1>
    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <h5 class="card-title">Product Name</h5>
            <input type="text" class="form-control" name="name" value="{{ $product->name }}" required>
        </div>
        <div class="mb-3">
            <h5 class="card-title">Product Description</h5>
            <textarea class="form-control" name="description" required>{{ $product->description }}</textarea>
        </div>
        <div class="mb-3">
            <h5 class="card-title">Product Price</h5>
            <input type="number" class="form-control" name="price" value="{{ $product->price }}" step="0.01" required>
        </div>
        <button type="submit" class="btn btn-primary">Update Product</button>
    </form>
</div>

@endsection