@extends('layouts.master')

@section('title', 'Shopping Cart')

@section('content')
<style>
    .cart-container {
        padding-top: 100px;
        min-height: 100vh;
        font-family: sans-serif;
    }
    
    .cart-container * {
        font-weight: bold !important;
    }
    
    .cart-title {
        font-size: 24px;
        margin-bottom: 30px;
    }
    
    .cart-item {
        border-bottom: 1px solid #eee;
        padding: 20px 0;
    }
    
    .cart-item-image {
        width: 100px;
        height: 120px;
        object-fit: cover;
        border-radius: 4px;
    }
    
    .cart-item-name {
        font-size: 16px;
        margin-bottom: 5px;
    }
    
    .cart-item-size {
        font-size: 14px;
        color: #666;
        margin-bottom: 5px;
    }
    
    .cart-item-price {
        font-size: 16px;
        color: #000;
    }
    
    .quantity-btn {
        width: 30px;
        height: 30px;
        border: 1px solid #ddd;
        background: white;
        cursor: pointer;
        font-size: 16px;
        border-radius: 4px;
    }
    
    .quantity-input {
        width: 50px;
        height: 30px;
        border: 1px solid #ddd;
        text-align: center;
        font-size: 14px;
        margin: 0 5px;
    }
    
    .remove-btn {
        background: none;
        border: none;
        color: #999;
        font-size: 12px;
        cursor: pointer;
        text-decoration: underline;
        padding: 0;
    }
    
    .remove-btn:hover {
        color: #000;
    }
    
    .cart-summary {
        background: #f9f9f9;
        padding: 20px;
        border-radius: 8px;
        margin-top: 30px;
    }
    
    .summary-title {
        font-size: 18px;
        margin-bottom: 15px;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        font-size: 14px;
    }
    
    .summary-total {
        font-size: 18px;
        border-top: 1px solid #ddd;
        padding-top: 10px;
        margin-top: 10px;
    }
    
    .checkout-btn {
        width: 100%;
        padding: 15px;
        background: #000;
        color: white;
        border: none;
        font-size: 14px;
        cursor: pointer;
        margin-top: 20px;
        border-radius: 6px;
        text-transform: uppercase;
    }
    
    .checkout-btn:hover {
        background: #333;
    }
    
    .continue-shopping {
        color: #000;
        text-decoration: underline;
        font-size: 14px;
        display: inline-block;
        margin-top: 15px;
    }
    
    .empty-cart {
        text-align: center;
        padding: 50px 0;
    }
    
    .empty-cart-title {
        font-size: 18px;
        margin-bottom: 10px;
    }
    
    .empty-cart-text {
        color: #666;
        margin-bottom: 20px;
    }
</style>

<div class="cart-container">
    <div class="container">
        <h1 class="cart-title">SHOPPING CART</h1>
        
        @if(count($products) > 0)
        <div class="row">
            <!-- ITEM CART -->
            <div class="col-lg-8">
                @foreach($products as $index => $item)
                <div class="cart-item">
                    <div class="row align-items-center">
                        <!-- GAMBAR -->
                        <div class="col-3 col-md-2">
                            <img src="{{ asset('images/products/' . $item['product']->image) }}" 
                                 alt="{{ $item['product']->name }}"
                                 class="cart-item-image">
                        </div>
                        
                        <!-- INFO PRODUK -->
                        <div class="col-6 col-md-5">
                            <div class="cart-item-name">{{ $item['product']->name }}</div>
                            <div class="cart-item-size">Size: {{ $item['size'] }}</div>
                            <div class="cart-item-price">Rp {{ number_format($item['product']->price, 0, ',', '.') }}</div>
                        </div>
                        
                        <!-- QUANTITY -->
                        <div class="col-6 col-md-3">
                            <div class="d-flex align-items-center">
                                <button class="quantity-btn" onclick="updateQuantity({{ $index }}, -1)">-</button>
                                <input type="text" value="{{ $item['quantity'] }}" class="quantity-input" readonly>
                                <button class="quantity-btn" onclick="updateQuantity({{ $index }}, 1)">+</button>
                            </div>
                        </div>
                        
                        <!-- SUBTOTAL & REMOVE -->
                        <div class="col-6 col-md-2 text-end">
                            <div class="cart-item-price mb-2">
                                Rp {{ number_format($item['product']->price * $item['quantity'], 0, ',', '.') }}
                            </div>
                            <form action="{{ url('/cart/remove/' . $index) }}" method="POST">
                                @csrf
                                <button type="submit" class="remove-btn">Remove</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- SUMMARY -->
            <div class="col-lg-4">
                <div class="cart-summary">
                    <div class="summary-title">ORDER SUMMARY</div>
                    
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>
                    
                    <div class="summary-row summary-total">
                        <span>Total</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    
                    <button class="checkout-btn" onclick="checkout()">
                        Checkout
                    </button>
                    
                    <a href="{{ url('/products') }}" class="continue-shopping">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
        @else
        <!-- KERANJANG KOSONG -->
        <div class="empty-cart">
            <div class="empty-cart-title">Your cart is empty</div>
            <div class="empty-cart-text">Add some products to your cart</div>
            <a href="{{ url('/products') }}" class="checkout-btn" style="width: auto; padding: 10px 30px;">
                Shop Now
            </a>
        </div>
        @endif
    </div>
</div>

<script>
function updateQuantity(index, change) {
    // Kirim request untuk update quantity
    // (Untuk sederhana, redirect ke route update)
    window.location.href = `/cart/update/${index}/${change}`;
}

function checkout() {
    alert('Proceeding to checkout...');
    // Di sini nanti redirect ke halaman checkout
    // window.location.href = '/checkout';
}

// Update cart count di navbar (jika ada)
document.addEventListener('DOMContentLoaded', function() {
    const cartCount = {{ count($products) }};
    const cartBadge = document.querySelector('.cart-badge');
    if (cartBadge) {
        cartBadge.textContent = cartCount;
        cartBadge.style.display = cartCount > 0 ? 'inline-block' : 'none';
    }
});
</script>
@endsection