<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Fashion Store')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        :root {
            --primary: #f97316;
            /* orange-500 */
            --primary-dark: #ea580c;
            /* orange-600 */
            --primary-light: #fff7ed;
            /* soft background */
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            padding-top: 20px;
            background-color: #fff;
        }

        .navbar-brand {
            font-weight: bold;
            letter-spacing: 1px;
            color: var(--primary) !important;
        }

        footer {
            background: #111;
            color: #bbb;
        }

        footer a {
            color: #bbb;
            text-decoration: none;
        }

        footer a:hover {
            color: var(--primary);
        }

        /* NAV LINKS */
        .navbar .nav-link {
            color: #555;
            font-weight: 500;
            position: relative;
        }

        .navbar .nav-link.active {
            color: var(--primary);
            font-weight: 700;
        }

        .navbar .nav-link.active::after {
            content: "";
            position: absolute;
            width: 100%;
            height: 2px;
            bottom: -6px;
            left: 0;
            background-color: var(--primary);
        }

        .navbar .sale-link.active {
            color: var(--primary) !important;
        }

        .navbar .sale-link.active::after {
            background-color: var(--primary);
        }

        .icon-links a {
            position: relative;
            z-index: 1000;
        }

        /* SEARCH */
        .search-bar .form-control {
            background-color: #f5f5f5;
            border: 1px solid var(--primary);
            box-shadow: none;
            height: 40px;
            font-size: 14px;
            padding-left: 14px;
        }

        .search-bar .form-control:focus {
            border-color: var(--primary);
            box-shadow: none;
            outline: none;
            background-color: #f5f5f5;
        }

        .search-bar .btn-search {
            background-color: #fff;
            border: 1px solid var(--primary);
            border-left: none;
            color: var(--primary);
            width: 46px;
        }

        .search-bar .btn-search:hover {
            background-color: var(--primary);
            color: #fff;
        }

        /* BUTTONS */
        .btn-dark {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .btn-dark:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        /* PRODUCT CARD */
        .product-card {
            background: #fff;
            overflow: hidden;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.06);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .product-card:hover {
            box-shadow: 0 0 1px var(--primary);
        }

        .product-image img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            background: #f8f8f8;
        }

        .product-info {
            padding: 8px 10px;
        }

        .product-title {
            font-size: 14px;
            line-height: 1.3;
            height: 2.6em;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .product-price {
            color: var(--primary);
            font-weight: 600;
            font-size: 16px;
            margin-top: 4px;
        }

        .product-rating {
            font-size: 12px;
            margin-top: 2px;
            color: var(--primary);
        }

        /* PRICE FILTER */
        .price-filter li {
            margin-bottom: 8px;
        }

        .price-filter a {
            display: block;
            padding: 6px 10px;
            border-radius: 4px;
            color: #6c757d;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .price-filter a.active {
            background-color: var(--primary);
            color: #fff;
            font-weight: 500;
        }

        /* CART BADGE */
        .cart-badge {
            position: absolute;
            top: 0;
            left: 30px;
            background: var(--primary);
            color: #fff;
            font-size: 10px;
            font-weight: 600;
            min-width: 18px;
            height: 18px;
            line-height: 18px;
            text-align: center;
            border-radius: 10%;
        }

        .icon-orange {
            color: var(--primary);
        }
    </style>


    @stack('styles')
</head>

<body class="background">
    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container position-relative">
            <a class="navbar-brand" href="/">
                <img src="{{ asset('images/PSVSHOP.png') }}" alt="PSV SHOP Logo" height="50">
            </a>

            {{-- TOGGLER --}}
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">

                {{-- CENTER: GRID + SEARCH --}}
                <div class="position-absolute start-50 translate-middle-x d-flex align-items-center">

                    {{-- GRID ICON --}}
                    <div class="dropdown me-2">
                        <button class="btn btn-dark" data-bs-toggle="dropdown">
                            <i class="bi bi-grid-3x3-gap"></i>
                        </button>

                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('home') }}"><i class="bi bi-house"></i> Home</a>
                            </li>
                            <li><a class="dropdown-item" href="{{ route('shop.index') }}"><i class="bi bi-bag"></i>
                                    Shop</a></li>
                            @foreach($menuCategories as $category)
                                <li>
                                    <a class="dropdown-item"
                                        href="{{ route('shop.index', ['category' => $category->id]) }}">
                                        ▫️{{ $category->name }}
                                    </a>
                                </li>
                            @endforeach

                            <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-receipt"></i> Sale</a>
                            </li>
                        </ul>
                    </div>

                    {{-- SEARCH --}}
                    <form action="{{ route('shop.index') }}" method="GET" class="d-flex" style="width: 360px;">

                        <div class="input-group search-bar">
                            <input type="text" name="q" class="form-control" placeholder="Search products..."
                                value="{{ request('q') }}">

                            <button class="btn btn-dark" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- RIGHT: ICONS --}}
                <div class="d-flex align-items-center ms-auto gap-4">

                    {{-- USER --}}
                    @auth
                        <div class="d-flex align-items-center gap-2">

                            <i class="bi bi-person fs-4 icon-orange"></i>

                            <div class="d-flex flex-column lh-sm">
                                <span class="small text-muted">Welcome</span>

                                <div class="dropdown">
                                    <a href="#" class="dropdown-toggle fw-semibold text-dark text-decoration-none"
                                        data-bs-toggle="dropdown">
                                        {{ auth()->user()->name }}
                                    </a>

                                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('dashboard') }}">
                                                <i class="bi bi-person-circle me-2"></i> Account
                                            </a>
                                        </li>

                                        <li>
                                            <a class="dropdown-item" href="{{ route('user.orders.index') }}">
                                                <i class="bi bi-box-seam me-2"></i> Orders
                                            </a>
                                        </li>

                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>

                                        <li>
                                            <form method="POST" action="{{ route('logout') }}">
                                                @csrf
                                                <button class="dropdown-item text-danger">
                                                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                    @else
                        <div class="d-flex align-items-center gap-2">

                            <i class="bi bi-person fs-3 icon-orange"></i>

                            <div class="d-flex flex-column lh-sm">
                                <span class="small text-muted">Welcome</span>

                                {{-- ONE LINE LOGIN / REGISTER --}}
                                <div class="d-flex align-items-center lh-sm">
                                    <a href="{{ route('login') }}" class="fw-semibold text-dark text-decoration-none">
                                        Login
                                    </a>
                                    <span class="mx-1 text-muted">/</span>
                                    <a href="{{ route('register') }}" class="fw-semibold text-dark text-decoration-none">
                                        Register
                                    </a>
                                </div>
                            </div>

                        </div>

                    @endauth

                    {{-- WISHLIST --}}
                    <a href="{{ route('wishlist.index') }}"
                        class="d-flex align-items-center gap-2 text-dark text-decoration-none position-relative">

                        <i class="bi bi-heart fs-4 icon-orange"></i>

                        @if($wishlistCount > 0)
                            <span class="cart-badge">
                                {{ $wishlistCount }}
                            </span>
                        @endif

                        <div class="d-flex flex-column lh-sm">
                            <span class="small text-muted">&nbsp;</span>
                            <span class="fw-semibold">Wishlist</span>
                        </div>
                    </a>

                    {{-- CART --}}
                    <a href="{{ route('cart.index') }}"
                        class="d-flex align-items-center gap-2 text-dark text-decoration-none position-relative">

                        <i class="bi bi-cart fs-4 icon-orange"></i>

                        @if($cartCount > 0)
                            <span class="cart-badge">
                                {{ $cartCount }}
                            </span>
                        @endif
                        <div class="d-flex flex-column lh-sm">
                            <span class="small text-muted">&nbsp;</span>
                            <span class="fw-semibold">Cart</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="mt-5 pt-5 pb-4 text-light" style="background:#111;">
        <div class="container">

            <div class="row gy-4">

                {{-- BRAND --}}
                <div class="col-md-4">
                    <h5 class="fw-bold" style="color:#f97316;">PSV STORE</h5>
                    <p class="text-secondary">
                        Premium clothing store for men, women, and kids.
                        Discover modern fashion with comfort and confidence.
                    </p>

                    {{-- Social Icons --}}
                    <div class="d-flex gap-3 mt-3">
                        <a href="#" class="footer-social"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="footer-social"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="footer-social"><i class="bi bi-tiktok"></i></a>
                        <a href="#" class="footer-social"><i class="bi bi-twitter-x"></i></a>
                    </div>
                </div>

                {{-- SHOP --}}
                <div class="col-md-2">
                    <h6 class="fw-semibold text-white mb-3">Shop</h6>
                    <ul class="list-unstyled footer-links">
                        <li><a href="#">Men</a></li>
                        <li><a href="#">Women</a></li>
                        <li><a href="#">Kids</a></li>
                        <li><a href="#" class="text-danger">Sale</a></li>
                    </ul>
                </div>

                {{-- CUSTOMER SERVICE --}}
                <div class="col-md-3">
                    <h6 class="fw-semibold text-white mb-3">Customer Service</h6>
                    <ul class="list-unstyled footer-links">
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="#">FAQ</a></li>
                        <li><a href="#">Returns</a></li>
                        <li><a href="#">Shipping Policy</a></li>
                    </ul>
                </div>

                {{-- NEWSLETTER --}}
                <div class="col-md-3">
                    <h6 class="fw-semibold text-white mb-3">Newsletter</h6>
                    <p class="text-secondary small">
                        Subscribe to get updates on new arrivals and offers.
                    </p>
                    <form>
                        <div class="input-group">
                            <input type="email" class="form-control" placeholder="Your email">
                            <button class="btn btn-orange">
                                Subscribe
                            </button>
                        </div>
                    </form>
                </div>

            </div>

            <hr class="border-secondary mt-4">

            <div class="text-center small text-secondary">
                © {{ date('Y') }} PSV STORE. All rights reserved.
            </div>

        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>

</html>