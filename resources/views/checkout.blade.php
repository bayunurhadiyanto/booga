@extends('layouts.master')

@section('title', 'Checkout')
@section('content')
    <div style="padding-top: 50px; min-height: 100vh;">
        <div class="container">

            <!-- NOTIFIKASI ORDER BERHASIL -->
            @if (session('order_success') && session('order_success_data'))
                @php
                    $orderData = session('order_success_data');
                @endphp

                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle fa-2x me-3"></i>
                        <div>
                            <h5 class="alert-heading mb-1">Order Successful!</h5>
                            <p class="mb-0">
                                Alamat pembayaran telah dikirim ke email
                                <strong>{{ $orderData['customer_email'] }}</strong>.
                                Silakan cek inbox atau spam folder.
                            </p>
                            <div class="mt-2">
                                <small>
                                    <strong>Order No:</strong> {{ $orderData['order_number'] }} |
                                    <strong>Total:</strong> Rp {{ number_format($orderData['total'], 0, ',', '.') }}
                                </small>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @php
                    session()->forget('order_success_data');
                    session()->forget('order_success');
                @endphp
            @else
                <!-- CART KOSONG -->
                @if (isset($cart_empty) && $cart_empty)
                    <div class="text-center py-5">
                        <h4 class="mb-3">Your cart is empty</h4>
                        <p class="text-muted mb-4">Add some products to your cart before checkout</p>
                        <a href="/products" class="btn btn-outline-dark px-5">Shop Now</a>
                    </div>
                @else
                    <!-- CART ADA ISI -->
                    <div class="row">
                        <!-- FORM PEMESANAN -->
                        <div class="col-lg-8">
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-body">
                                    <h4 class="fw-bold mb-4">Shipping Information</h4>

                                    <form action="{{ route('order.process') }}" method="POST" id="checkout-form">
                                        @csrf

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Full Name</label>
                                                <input type="text" name="name" class="form-control" required>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Phone Number</label>
                                                <input type="tel" name="phone" class="form-control" required>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Email Address</label>
                                            <input type="email" name="email" class="form-control" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Shipping Address</label>
                                            <textarea name="address" class="form-control" rows="3" required></textarea>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">City</label>
                                                <input type="text" name="city" class="form-control" required>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Postal Code</label>
                                                <input type="text" name="postal_code" class="form-control" required>
                                            </div>
                                        </div>

                                        <!-- SHIPMENT METHOD -->
                                        <div class="mb-3">
                                            <h5 class="fw-bold mb-3">Shipment Method</h5>
                                            <select name="shipment_method" class="form-select" required>
                                                <option value="" selected disabled>Select Shipment Method</option>
                                                <option value="jne">JNE</option>
                                                <option value="jnt">JNT</option>
                                            </select>
                                        </div>

                                        <!-- PAYMENT METHOD -->
                                        <div class="mb-3">
                                            <h5 class="fw-bold mb-3">Payment Method</h5>
                                            <select name="payment_method" class="form-select" required>
                                                <option value="" selected disabled>Select Payment Method</option>
                                                <option value="mandiri">QRIS</option>
                                                <option value="bri">Ovo</option>
                                                <option value="bca">Virtual Account</option>
                                                <option value="alfamart">Alfamart</option>
                                                <option value="indomaret">Indomaret</option>
                                                <option value="indomaret">Credit/Debit Card</option>
                                            </select>
                                        </div>

                                        <div class="mt-4">
                                            <button type="submit" class="btn btn-dark w-100 btn-lg">
                                                <span class="fw-bold">Order Now</span>
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- ORDER SUMMARY -->
                        <div class="col-lg-4">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body">
                                    <h4 class="fw-bold mb-4">Order Summary</h4>

                                    <!-- LIST PRODUK -->
                                    <div class="mb-3" style="max-height: 250px; overflow-y: auto;">
                                        @foreach ($products as $item)
                                            <div class="d-flex mb-2">
                                                <div class="flex-shrink-0">
                                                    <img src="{{ asset('storage/' . $item['product']->image) }}"
                                                        alt="{{ $item['product']->name }}"
                                                        style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <h6 class="mb-0 fw-bold">{{ $item['product']->name }}</h6>
                                                    <small class="text-muted">Size: {{ $item['size'] }}</small>
                                                    <div class="d-flex justify-content-between">
                                                        <span class="text-muted">Qty: {{ $item['quantity'] }}</span>
                                                        <span class="fw-bold">Rp
                                                            {{ number_format($item['product']->price * $item['quantity'], 0, ',', '.') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <hr>

                                    <!-- RINGKASAN HARGA -->
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Subtotal</span>
                                            <span class="fw-bold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                        </div>

                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Shipping</span>
                                            <span class="fw-bold">Rp {{ number_format($shipping, 0, ',', '.') }}</span>
                                        </div>
                                    </div>

                                    <hr>

                                    <!-- TOTAL -->
                                    <div class="d-flex justify-content-between mb-4">
                                        <span class="fw-bold">Total</span>
                                        <span class="fw-bold fs-5">Rp
                                            {{ number_format($subtotal + $shipping, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif <!-- CART ADA ISI -->
            @endif <!-- END ORDER SUCCESS -->
        </div>
    </div>

    <style>
        .form-control:focus,
        .form-select:focus {
            border-color: #000;
            box-shadow: 0 0 0 0.25rem rgba(0, 0, 0, 0.1);
        }

        .btn-dark {
            background-color: #000;
            border-color: #000;
            padding: 12px;
        }

        .btn-dark:hover {
            background-color: #333;
            border-color: #333;
        }

        select.form-select option[value=""] {
            color: #6c757d;
            font-style: italic;
        }

        select.form-select:invalid {
            color: #6c757d;
        }

        select.form-select:valid {
            color: #000;
        }

        .alert-success {
            border-left: 5px solid #198754;
        }
    </style>

    <script>
        // Validasi form sederhana
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('checkout-form');

            if (form) {
                form.addEventListener('submit', function(e) {
                    let valid = true;

                    // Cek semua input required
                    const requiredInputs = form.querySelectorAll('[required]');
                    requiredInputs.forEach(input => {
                        if (!input.value.trim()) {
                            valid = false;
                            input.classList.add('is-invalid');
                        } else {
                            input.classList.remove('is-invalid');
                        }
                    });

                    if (!valid) {
                        e.preventDefault();
                        alert('Please fill in all required fields.');
                    }
                });
            }
        });
    </script>
@endsection