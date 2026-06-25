@extends('layouts.master')

@section('title', $product->name)
@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert"
            style="position: fixed; top: 100px; right: 20px; z-index: 9999;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <style>
        .product-page {
            padding-top: 50px;
            min-height: 100vh;
        }

        .product-page * {
            font-weight: bold !important;
        }

        .product-img {
            width: 100%;
            height: 500px;
            object-fit: contain;
            margin-bottom: 20px;
            transition: transform 0.5s ease;
        }

        .product-img:hover {
            transform: scale(1.05);
        }

        .product-name {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .product-category {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
        }

        .product-price {
            font-size: 20px;
            margin-bottom: 25px;
        }

        .size-label {
            font-size: 14px;
            margin-bottom: 10px;
            display: block;
        }

        .size-btn {
            width: 50px;
            height: 35px;
            border: 1px solid #ddd;
            background: white;
            font-size: 12px;
            margin-right: 10px;
            margin-bottom: 10px;
            border-radius: 4px;
            cursor: pointer;
        }

        .size-btn.active {
            background: #000;
            color: white;
            border-color: #000;
        }

        .cart-btn,
        .buy-btn {
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            cursor: pointer;
        }

        .cart-btn {
            background: #000;
            color: white;
            border: none;
            margin-top: 20px;
        }

        .buy-btn {
            background: white;
            color: #000;
            border: 1px solid #000;
            margin-top: 10px;
        }

        .description {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .description h4 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .description p {
            font-size: 14px;
            color: #333;
        }

        .related-title {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .related-img {
            width: 100%;
            height: auto;
            margin-bottom: 10px;
            border-radius: 4px;
            object-fit: contain;
            transition: transform 0.5s ease;
        }

        .related-img:hover {
            transform: scale(1.05);
        }

        @media (max-width: 992px) {
            .product-img {
                height: 400px;
            }
        }

        @media (max-width: 768px) {
            .product-img {
                height: 300px;
            }

            .product-name {
                font-size: 20px;
            }

            .product-price {
                font-size: 18px;
            }

            .related-title {
                font-size: 16px;
            }
        }

        @media (max-width: 576px) {
            .product-img {
                height: 250px;
            }

            .product-name {
                font-size: 18px;
            }

            .product-price {
                font-size: 16px;
            }
        }
    </style>

    <div class="product-page">
        <div class="container">
            <div class="row">
                <!-- GAMBAR PRODUK -->
                <div class="col-lg-6 mb-4">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="product-img"
                        onerror="this.src='https://via.placeholder.com/800x1000/EEE?text=Product+Image'">
                </div>

                <!-- INFORMASI PRODUK -->
                <div class="col-lg-6">
                    <div class="mb-4">
                        <div
                            style="background:{{ $product->stock > 0 ? 'black' : '#eee' }};
                                color:{{ $product->stock > 0 ? 'white' : '#666' }};
                                padding:5px 10px;display:inline-block;font-size:12px;">
                            {{ $product->stock > 0 ? 'IN STOCK' : 'OUT OF STOCK' }}
                        </div>
                    </div>

                    <h1 class="product-name">{{ $product->name }}</h1>
                    <div class="product-category">
                        {{ $product->category?->name }}
                    </div>
                    <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>

                    @php
                        $sizes = [];
                        if (!empty($product->sizes)) {
                            $sizes = is_string($product->sizes) ? json_decode($product->sizes, true) : $product->sizes;
                        }
                    @endphp

                    @if (!empty($sizes))
                        <div class="mb-4">
                            <span class="size-label">SELECT SIZE</span>
                            <div>
                                @foreach ($sizes as $size)
                                    <button type="button" class="size-btn"
                                        onclick="pilihUkuran(this, '{{ $size }}')">
                                        {{ $size }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($product->stock > 0)
                        <button class="cart-btn" onclick="tambahKeKeranjang()">Add to Cart</button>
                        <button class="buy-btn" onclick="beliSekarang()">Buy Now</button>
                    @else
                        <button class="cart-btn" disabled style="background: #ccc; cursor: not-allowed;">Out of
                            Stock</button>
                    @endif


                    <div class="description">
                        <h4>Product Details</h4>
                        <p>{{ $product->description ?? 'Premium quality ' . $product->category . ' made from finest materials.' }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="row mt-5 pt-4 border-top">
                <div class="col-12">
                    <h4 class="related-title">You Might Also Like</h4>
                    <div class="row">
                        @php
                            $otherProducts = App\Models\Product::where('id', '!=', $product->id)->limit(3)->get();
                        @endphp
                        @foreach ($otherProducts as $other)
                            <div class="col-lg-4 col-md-4 col-sm-6 mb-4">
                                <a href="{{ url('/products/' . $other->id) }}"
                                    style="text-decoration: none; color: inherit;">
                                    <img src="{{ asset('storage/' . $other->image) }}" alt="{{ $other->name }}"
                                        class="related-img"
                                        onerror="this.src='https://via.placeholder.com/800x1000/EEE?text=Product+Image'">
                                    <div style="font-size: 14px; margin-bottom: 5px;">{{ $other->name }}</div>
                                    <div style="font-size: 14px; color: #000;">Rp
                                        {{ number_format($other->price, 0, ',', '.') }}</div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    <form id="add-to-cart-form" method="POST" action="{{ url('/cart/add/' . $product->id) }}" style="display: none;">
        @csrf
        <input type="hidden" name="size" id="form-size">
        <input type="hidden" name="quantity" value="1">
        <input type="hidden" name="redirect" id="form-redirect" value="">
    </form>

    <script>
        let ukuranDipilih = null;

        function pilihUkuran(tombol, ukuran) {
            document.querySelectorAll('.size-btn').forEach(t => t.classList.remove('active'));
            tombol.classList.add('active');
            ukuranDipilih = ukuran;
        }

        function tambahKeKeranjang() {
            if (!ukuranDipilih) {
                alert('Please select a size first');
                return;
            }
            document.getElementById('form-size').value = ukuranDipilih;
            document.getElementById('form-redirect').value = '';
            document.getElementById('add-to-cart-form').submit();
        }

        function beliSekarang() {
            if (!ukuranDipilih) {
                alert('Please select a size first');
                return;
            }
            document.getElementById('form-size').value = ukuranDipilih;
            document.getElementById('form-redirect').value = 'checkout';
            document.getElementById('add-to-cart-form').submit();
        }

        // PILIH UKURAN PERTAMA SAAT HALAMAN DIMUAT
        document.addEventListener('DOMContentLoaded', function() {
            const tombolPertama = document.querySelector('.size-btn');
            if (tombolPertama) pilihUkuran(tombolPertama, tombolPertama.textContent.trim());
        });
    </script>
@endsection