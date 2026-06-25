<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Booga Admin')</title> #
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background: #f5f5f5;
        }

        .sidebar {
            width: 250px;
            background: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            border-right: 1px solid #eee;
            padding: 20px 0;
        }

        .logo {
            font-size: 24px;
            font-weight: 900;
            color: #000;
            text-align: center;
            margin-bottom: 30px;
            padding: 0 20px;
        }

        .nav-section {
            margin-bottom: 25px;
            padding: 0 20px;
        }

        .section-title {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 15px;
            font-weight: 600;
        }

        .nav-links a {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #333;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 6px;
            font-size: 14px;
            transition: 0.3s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            background: #000 !important;
            color: white !important;
        }

        .main-content {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
        }

        .page-title {
            font-size: 28px;
            font-weight: 400;
            color: #000;
        }

        .btn {
            border-radius: 0;
        }

        .btn-dark {
            background-color: #000;
            border-color: #000;
        }

        .btn-outline-dark {
            color: #000;
            border-color: #000;
        }

        .btn-outline-dark:hover {
            background-color: #000;
            color: white;
        }

        .form-control,
        .form-select {
            border-radius: 0;
            border: 1px solid #ddd;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #000;
            box-shadow: none;
        }

        .border-minimal {
            border: 1px solid #eee !important;
        }

        .bg-light-gray {
            background-color: #f9f9f9 !important;
        }

        @media (max-width:768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: 0.3s;
                z-index: 1000;
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <img src="{{ asset('images/logo.png') }}" alt="Brand Logo"
            style="height: 40px; width: auto; margin-left: 6vh; margin-bottom: 5vh; margin-top: 10px;">

        <div class="nav-section">
            <div class="section-title">Navigation</div>
            <ul class="nav-links list-unstyled">
                <li class="mb-2">
                    <a href="{{ route('home') }}"><i class="fas fa-house"></i> Home</a>
                </li>
                <li class="mb-2">
                    <a href="{{ route('admin.dashboard') }}"
                        class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="mb-2">
                    <a href="{{ route('admin.reports') }}" class="{{ request()->is('admin/reports') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i> Reports
                    </a>
                </li>
                <li class="mb-2">
                    <a href="{{ route('admin.products.create') }}"><i class="fas fa-tshirt"></i> Add Product</a>
                </li>
                <li class="mb-2">
                    <a href="{{ route('admin.product-categories.index') }}">
                        <i class="fas fa-tags"></i> Categories
                    </a>
                </li>
            </ul>
        </div>
        <div class="nav-section">
            <div class="section-title">System</div>
            <ul class="nav-links list-unstyled">
                <li>
                    <form id="logoutForm" action="{{ route('logout') }}" method="POST">
                        @csrf
                        <a href="#"
                            onclick="event.preventDefault(); document.getElementById('logoutForm').submit();">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </form>
                </li>
            </ul>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Bar -->
        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
            <button class="btn d-md-none" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            <h1 class="page-title m-0">@yield('page-title', 'Dashboard')</h1>
        </div>

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        if (menuToggle) {
            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('open');
            });
        }
    </script>

    @yield('scripts')
</body>

</html>
