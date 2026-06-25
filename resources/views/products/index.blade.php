@extends('layouts.master')

@section('title', 'Products')
@section('content')

    <style>
        /* CONTAINER & FONT */
        .catalog-container {
            min-height: 100vh;
            font-family: sans-serif;
            font-weight: bold;
            padding-top: 40px;
        }

        .catalog-container * {
            font-weight: bold !important;
        }

        .page-title {
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
            text-transform: uppercase;
        }

        /* FILTER */
        .filter-section {
            border: 1px solid #eee;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 12px;
        }

        .filter-title {
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .filter-option {
            font-size: 14px;
            margin-bottom: 8px;
            cursor: pointer;
        }

        /* SIZE BUTTON */
        .size-btn {
            width: 36px;
            height: 36px;
            border: 1px solid #ddd;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 8px 8px 0;
            cursor: pointer;
            background: white;
        }

        .size-btn:hover,
        .size-btn.active {
            border-color: #000;
            background: #000;
            color: white;
        }

        /* SEARCH */
        .input-group {
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 15px;
        }

        .input-group-text {
            border: none;
            background: white;
            padding: 0 15px;
        }

        .search-input {
            border: none !important;
            box-shadow: none !important;
            padding-left: 5px;
            font-size: 13px;
            border-radius: 10px !important;
        }

        /* PRODUCT CARD */
        .product-card {
            display: block;
            color: black;
            margin-bottom: 40px;
            text-decoration: none;
            transition: transform 0.3s;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        .product-image {
            width: 100%;
            max-height: 480px;
            object-fit: scale-down;
            margin-bottom: 12px;
        }

        .product-name {
            font-size: 13px;
            margin-bottom: 4px;
        }

        .product-price {
            font-size: 13px;
        }

        /* PRICE RADIO */
        .price-radio {
            cursor: pointer;
            width: 18px;
            height: 18px;
            margin-right: 10px;
            margin-bottom: 2px;
            vertical-align: middle;
        }

        .price-radio:checked {
            accent-color: black;
        }
    </style>

    <div class="catalog-container">
        <div class="container">
            <div class="row">

                <!-- FILTER SIDEBAR --!>
                <div class="col-lg-3 col-md-4 mb-4">

                    <!-- SEARCH --!>
                    <div class="filter-section">
                        <form method="GET" action="{{ url('/products') }}">
                            <input type="hidden" name="price" value="{{ request('price') }}">
                            <input type="hidden" name="size" value="{{ request('size') }}">

                            <div class="input-group">
                                <span class="input-group-text">
                                <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" name="search" class="form-control search-input"
                                       placeholder="Search products..."
                                       value="{{ request('search') }}">
                            </div>
                        </form>
                    </div>

                    <!-- PRICE FILTER --!>s
                    <div class="filter-section">
                        <div class="filter-title">Price</div>
                        <form method="GET" action="{{ url('/products') }}">
                            <input type="hidden" name="search" value="{{ request('search') }}">
                            <input type="hidden" name="size" value="{{ request('size') }}">
                            @foreach ([
                              '' => 'All Prices',
                              '0-500000' => 'Under Rp 500.000',
                              '500000-1000000' => 'Rp 500.000 - Rp 1.000.000',
                              '1000000-2000000' => 'Rp 1.000.000 - Rp 2.000.000',
                              '2000000-up' => 'Rp 2.000.000 ++',
                              ] as $value => $label)
                            <div>
                                <input type="radio" name="price" value="{{ $value }}" class="price-radio" onchange="this.form.submit()"
                                       {{ request('price') === $value ? 'checked' : ($value === '' && !request('price') ? 'checked' : '') }}>
                                <label class="filter-option">{{ $label }}</label>
                            </div>
                            @endforeach
                        </form>
                    </div>
                </div>

                <!-- PRODUCTS --!>
                <div class="col-lg-9 col-md-8">
                    <div class="row">
                        @forelse($products as $product)
    <div class="col-lg-4 col-md-6 col-sm-6">
                                <a href="{{ url('/products/' . $product->id) }}" class="product-card">
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         class="product-image"
                                         onerror="this.src='https://via.placeholder.com/800x1000'">
                                    <div class="product-name">{{ $product->name }}</div>
                                    <div class="product-price">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </div>
                                </a>
                            </div>
                          @empty
                            <div class="text-center py-5 col-12">
                                <p>No products found</p>
                                <a href="{{ url('/products') }}">View all products</a>
                            </div>
                         @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
