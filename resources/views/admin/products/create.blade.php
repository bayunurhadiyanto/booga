@extends('layouts.admin')

@section('title', 'Add Product')
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

@section('content')
    <h4 class="mb-4">Add New Product</h4>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-control" required>
                <option value="" class="text-muted">Select Category</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" name="price" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Write product description..." required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Colors</label>
            <input type="text" name="colors" class="form-control" value="">
        </div>

        <div class="mb-3">
            <label class="form-label">Sizes</label>
            <div class="d-flex flex-wrap">
                @foreach (['S', 'M', 'L', 'XL'] as $size)
                    <label class="me-2">
                        <input type="checkbox" name="sizes[]" value="{{ $size }}">
                        {{ $size }}
                    </label>
                @endforeach
            </div>
        </div>


        <div class="mb-3">
            <label class="form-label">Product Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-dark">Add Product</button>
    </form>
@endsection