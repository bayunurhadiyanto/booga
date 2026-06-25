@extends('layouts.master')

@section('title', 'Order Success')
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

@section('content')
<div style="padding-top: 100px; min-height: 100vh;">
    <div class="container">
        
        <!-- NOTIFIKASI SUCCESS -->
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle fa-2x me-3"></i>
                <div>
                    <h5 class="alert-heading mb-1">Order Successful!</h5>
                    <p class="mb-0">{{ session('success') }}</p>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif
        
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-check-circle fa-4x text-success"></i>
            </div>
            <h2 class="mb-3">Thank You For Your Order!</h2>
            <p class="text-muted mb-4">Your order has been placed successfully.</p>
            
            <!-- INFORMASI PENTING -->
            <div class="alert alert-info mx-auto mb-4" style="max-width: 600px;">
                <div class="d-flex">
                    <i class="fas fa-envelope fa-2x me-3"></i>
                    <div>
                        <h5 class="alert-heading mb-2">Detail Pembayaran</h5>
                        <p class="mb-0">Alamat pembayaran dan instruksi transfer telah dikirim ke email:</p>
                        <strong>{{ $order->customer_email }}</strong>
                        <p class="mt-2 mb-0">Silakan cek inbox atau spam folder Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection