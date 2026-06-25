<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOOGA - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        main {
            flex: 1;
        }
        #mainNavbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            padding: 10px 0;
            background-color: #fff;
        }
        .nav-link {
            font-size: 14px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            font-weight: 600;
            margin: 0 8px;
            color: #000 !important;
            transition: color 0.3s ease;
        }
        .navbar-brand {
            padding: 0;
        }
        .navbar-brand img {
            height: 40px;
            width: auto;
            transition: transform 0.3s ease;
        }
        .cart-icon {
            color: #000 !important;
            font-size: 1.2rem;
            transition: color 0.3s ease;
        }
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -10px;
            background: #000;
            color: #fff;
            font-size: 11px;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 50%;
            min-width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .img-fluid {
            height: 40px !important;
            width: auto !important;
        }
        .navbar-toggler {
            border: none;
            padding: 5px 10px;
        }
        .navbar-toggler:focus {
            box-shadow: none;
            outline: none;
        }
        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml;charset=utf8,%3Csvg viewBox='0 0 30 30' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath stroke='rgba(0, 0, 0, 1)' stroke-width='2' stroke-linecap='round' stroke-miterlimit='10' d='M4 7h22M4 15h22M4 23h22'/%3E%3C/svg%3E");
            width: 24px;
            height: 24px;
        }
        .navbar-collapse {
            padding-top: 10px;
        }
        @media (min-width: 992px) {
            .navbar-collapse {
                padding-top: 0;
            }
        }
        .navbar-nav.align-items-center .nav-item {
            margin-left: 0.5rem;
            margin-right: 0.5rem;
        }
        @media (max-width: 991.98px) {
            #mainNavbar {
                padding: 8px 0;
            }
            .navbar-brand img {
                height: 35px;
            }
            .navbar-collapse {
                background-color: #fff;
                padding: 15px;
                margin-top: 10px;
                border-radius: 8px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }
            .navbar-nav.mx-auto {
                text-align: center;
                margin: 10px 0;
            }
            .navbar-nav.mx-auto .nav-item {
                margin: 8px 0;
            }
            .navbar-nav.align-items-center {
                flex-direction: row !important;
                justify-content: center;
                flex-wrap: wrap;
                gap: 15px;
                margin-top: 15px;
                padding-top: 15px;
                border-top: 1px solid #eee;
            }
            .nav-link {
                margin: 5px 0;
                padding: 8px 15px !important;
                display: inline-block;
            }
            .cart-badge {
                top: -5px;
                right: -8px;
            }
        }
        footer {
            background-color: #fff;
            border-top: 1px solid #eee;
            padding: 30px 0 20px !important;
        }
        footer p {
            margin-bottom: 5px;
        }
        .payment-image {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
        }
        @media (max-width: 768px) {
            .payment-image {
                max-width: 90%;
            }
        }
        @media (max-width: 576px) {
            .payment-image {
                max-width: 100%;
            }
        }
        @media (max-width: 768px) {
            footer {
                padding: 25px 0 15px !important;
            }
            footer p {
                font-size: 13px !important;
            }
        }
        @media (max-width: 576px) {
            footer p {
                font-size: 12px !important;
                padding: 0 15px;
            }
        }
        @media (max-width: 400px) {
            .navbar-brand img {
                height: 30px;
            }
            .navbar-nav.align-items-center {
                gap: 10px;
            }
        }
    </style>
</head>

<body>
    <!-- NAVBAR -->
    <nav id="mainNavbar" class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="BOOGA" class="img-fluid">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">HOME</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">CATALOG</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">ABOUT</a></li>
                </ul>

                <ul class="navbar-nav align-items-center">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">ADMIN</a></li>
                        @endif
                    @endauth

                    <li class="nav-item position-relative">
                        <a href="{{ route('cart') }}" class="nav-link p-0">
                            <i class="fas fa-shopping-bag cart-icon"></i>
                            @if($cartCount > 0)
                                <span class="cart-badge">{{ $cartCount }}</span>
                            @endif
                        </a>
                    </li>

                    @guest
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="nav-link p-0" title="Login">
                                <i class="bi bi-box-arrow-in-right fs-5"></i>
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn p-0 border-0" title="Logout">
                                    <i class="bi bi-box-arrow-right fs-5"></i>
                                </button>
                            </form>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- CONTENT -->
    <main>@yield('content')</main>

    <!-- FOOTER -->
    <footer class="bg-white text-black py-4">
        <div class="container">
            <p class="text-center mb-3" style="font-size:14px;">Payment Method</p>
            <div class="text-center mb-4">
                <img src="{{ asset('images/payment.png') }}" alt="Payment Methods" class="payment-image">
            </div>
            
            <p class="text-center mb-1" style="font-size:14px;">FIND US ON INSTAGRAM</p>
            <p class="text-center mb-0">
                <b>@booga.id</b>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.nav-link');
            const navbarCollapse = document.querySelector('.navbar-collapse');
            
            navLinks.forEach(link => {
                link.addEventListener('click', () => {
                    if (window.innerWidth < 992) {
                        new bootstrap.Collapse(navbarCollapse, {toggle: false}).hide();
                    }
                });
            });
        });
    </script>
</body>
</html>