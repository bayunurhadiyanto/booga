@extends('layouts.admin')

@section('title', 'BOOGA - Dashboard')
@section('page-title', 'Dashboard')

@section('content')

    <!-- STATS -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-minimal p-3">
                <div class="fs-5 fw-bold">{{ $totalOrders }}</div>
                <small class="text-muted">Total Orders</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-minimal p-3">
                <div class="fs-5 fw-bold">{{ $totalCustomers }}</div>
                <small class="text-muted">Customers</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-minimal p-3">
                <div class="fs-5 fw-bold">{{ $totalProducts }}</div>
                <small class="text-muted">Products</small>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-minimal p-3">
                <div class="fs-5 fw-bold">
                    Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                </div>
                <small class="text-muted">Revenue</small>
            </div>
        </div>
    </div>

    <!-- PRODUCT CATALOG -->
    <div class="card border-minimal mb-4 p-3">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h6 class="fw-semibold mb-0">Catalog Products</h6>
            <a href="{{ route('admin.products.create') }}" class="btn btn-dark btn-sm">
                <i class="fas fa-plus me-1"></i> Add Product
            </a>
        </div>

        <div class="table-responsive" style="max-height:400px; overflow-y:auto;">
            <table class="table table-hover align-middle mb-0">
                <thead class="text-muted small">
                    <tr>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Colors</th>
                        <th>Sizes</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        @php
                            $colors = is_string($product->colors)
                                ? json_decode($product->colors, true)
                                : $product->colors ?? [];

                            $sizes = is_string($product->sizes)
                                ? json_decode($product->sizes, true)
                                : $product->sizes ?? [];
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if ($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" width="40" class="border">
                                    @endif
                                    <div>
                                        <div class="fw-medium">{{ $product->name }}</div>
                                        <small class="text-muted">#{{ $product->id }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>{{ $product->category->name ?? '-' }}</td>

                            <td>
                                @if (!empty($colors))
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach ($colors as $color)
                                            <span class="badge rounded-pill text-bg-secondary">{{ $color }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>
                                @if (!empty($sizes))
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach ($sizes as $size)
                                            <span class="badge text-dark">{{ $size }}</span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                @if ($product->is_active)
                                    <span class="badge bg-success-subtle text-success">Active</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">Inactive</span>
                                @endif
                            </td>

                            <td class="text-end">
                                <div class="d-flex gap-1 justify-content-end">
                                    <a href="{{ route('admin.products.edit', $product->id) }}"
                                        class="btn btn-outline-dark btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST"
                                        onsubmit="return confirm('Delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No products available
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- RECENT ORDERS -->
    <div class="card border-minimal p-3">
        <h6 class="fw-semibold mb-2">Recent Orders</h6>
        <div class="table-responsive" style="max-height:400px; overflow-y:auto;">
            <table class="table table-hover align-middle mb-0">
                <thead class="text-muted small">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>#{{ $order->id }}</td>
                            <td>{{ $order->user->name ?? '-' }}</td>
                            <td>
                                <span class="badge bg-light text-dark">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                No orders found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection