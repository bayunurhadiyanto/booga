@extends('layouts.admin')

@section('title', 'Edit Product')
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

@section('content')
    <h4 class="mb-4">Edit Product</h4>

    @php
        $sizes = is_string($product->sizes) ? json_decode($product->sizes, true) : $product->sizes ?? [];
        $colors = is_string($product->colors) ? json_decode($product->colors, true) : $product->colors ?? [];
    @endphp

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Product Name</label>
            <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-control" required>
                <option value="" class="text-muted">Select Category</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $product->category_id == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="number" name="price" class="form-control" value="{{ $product->price }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Stock</label>
            <input type="number" name="stock" class="form-control" value="{{ $product->stock }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Write product description..." required>{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Colors</label>
            <input type="text" name="colors" class="form-control"
                value="{{ is_array($colors) ? implode(',', $colors) : $colors }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="is_active" class="form-control">
                <option value="1" {{ $product->is_active ? 'selected' : '' }}>Active</option>
                <option value="0" {{ !$product->is_active ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Sizes</label>
            <div class="d-flex flex-wrap">
                @foreach (['S', 'M', 'L', 'XL'] as $size)
                    <label class="me-2">
                        <input type="checkbox" name="sizes[]" value="{{ $size }}"
                            {{ in_array($size, $sizes) ? 'checked' : '' }}>
                        {{ $size }}
                    </label>
                @endforeach
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Product Image</label>
            @if ($product->image)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $product->image) }}" width="120" alt="{{ $product->name }}">
                </div>
            @endif
            <input type="file" name="image" class="form-control" accept="image/*">
        </div>

        <button type="submit" class="btn btn-dark">Update Product</button>
    </form>
@endsection