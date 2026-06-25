@extends('layouts.master')

@section('title', 'Shopping Cart')

@section('content')
    <div style="min-height: 100vh;">
        <div class="container">
            @if ($items->count() > 0)
                <div class="row">
                    <!-- ITEM KERANJANG -->
                    <div class="col-lg-8">
                        @foreach ($items as $item)
                            <div class="card mt-4 border-0 border-bottom rounded-0">
                                <div class="card-body">
                                    <div class="row align-items-center">

                                        <!-- GAMBAR PRODUK -->
                                        <div class="col-3">
                                            <img src="{{ asset('storage/' . $item->product->image) }}"
                                                alt="{{ $item->product->name }}" class="rounded"
                                                style="width:120px; height:120px; object-fit:cover;">
                                        </div>

                                        <!-- INFORMASI PRODUK -->
                                        <div class="col-5">
                                            <h6 class="mb-1">{{ $item->product->name }}</h6>
                                            <p class="text-muted mb-1 small">
                                                Size: {{ $item->size }}
                                            </p>
                                            <p class="mb-0 fw-bold">
                                                Rp {{ number_format($item->product->price, 0, ',', '.') }}
                                            </p>
                                        </div>

                                        <!-- JUMLAH PRODUK -->
                                        <div class="col-4 text-end">

                                            <div class="d-inline-flex align-items-center border rounded mb-1">
                                                <a href="{{ route('cart.update', [$item->id, -1]) }}"
                                                    class="px-3 py-1 text-dark text-decoration-none fs-5">−</a>

                                                <span class="px-3 fw-bold">
                                                    {{ $item->quantity }}
                                                </span>

                                                <a href="{{ route('cart.update', [$item->id, 1]) }}"
                                                    class="px-3 py-1 text-dark text-decoration-none fs-5">+</a>
                                            </div>

                                            <a href="{{ route('cart.remove', $item->id) }}"
                                                class="d-block small fw-bold text-dark">
                                                Remove
                                            </a>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>

                    <!-- RINGKASAN PESANAN -->
                    <div class="col-lg-4">
                        <div class="card mt-4 border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="fw-bold mb-4">Order Summary</h5>
                                <p class="text-muted mb-3">
                                    {{ $items->sum('quantity') }} items
                                </p>
                                @php
                                    $subtotal = 0;
                                @endphp

                                @foreach ($items as $item)
                                    @php
                                        $subtotal += $item->product->price * $item->quantity;
                                    @endphp
                                @endforeach

                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal</span>
                                    <span class="fw-bold">
                                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                                    </span>
                                </div>
                                <hr>

                                <div class="d-flex justify-content-between mb-4">
                                    <span class="fw-bold">Total</span>
                                    <span class="fw-bold fs-5">
                                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                                    </span>
                                </div>

                                <a href="{{ route('checkout') }}" class="btn btn-dark w-100 py-2 fw-bold">
                                    Checkout
                                </a>

                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- KERANJANG KOSONG -->
                <div class="text-center py-5">
                    <h4 class="mb-3">Your cart is empty</h4>
                    <p class="text-muted mb-4">Add some products to your cart</p>
                    <a href="/products" class="btn btn-outline-dark px-5">
                        Shop Now
                    </a>
                </div>
            @endif

        </div>
    </div>
@endsection