@extends('layouts.admin')

@section('title', 'Product Categories')

@section('content')
<h4 class="mb-4">Product Categories</h4>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('admin.product-categories.store') }}" class="mb-4">
    @csrf
    <div class="d-flex gap-2">
        <input type="text" name="name" class="form-control" placeholder="New category name" required>
        <button class="btn btn-dark">Add</button>
    </div>
</form>

<table class="table table-bordered">
    <thead>
        <tr>
            <th width="80%">Category Name</th>
            <th width="20%">Action</th>
        </tr>
    </thead>
    <tbody>
        @forelse($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>
                    <form method="POST"
                        action="{{ route('admin.product-categories.destroy', $category) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this category?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="2" class="text-center">No categories</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection