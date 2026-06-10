@extends('frontend.layouts.app')

@section('title', 'Home')

@section('content')

    {{-- HERO SECTION --}}
    <section class="hero-section position-relative">
        <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b" class="w-100 hero-image" alt="Fashion">

        <div class="hero-overlay d-flex align-items-center">
            <div class="container text-white">
                <h1 class="display-3 fw-bold mb-3">Elevate Your Style</h1>
                <p class="lead mb-4">Modern fashion crafted for confidence & comfort</p>

                <a href="{{ route('shop.index') }}" class="btn btn-orange btn-lg me-3 px-4">
                    Shop Now
                </a>

                <a href="{{ route('shop.index') }}" class="btn btn-outline-light btn-lg px-4">
                    Explore
                </a>
            </div>
        </div>
    </section>

    {{-- CATEGORIES --}}
    <section class="container my-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold section-title">Shop by Category</h2>
            <div class="divider"></div>
        </div>

        <div class="row g-4">
            @foreach($categories as $category)
                <div class="col-md-4">
                    <a href="{{ route('shop.index', ['category' => $category->id]) }}" class="text-decoration-none">

                        <div class="category-card position-relative">

                            @if(strtolower($category->name) == 'men')
                                <img src="{{ asset('images/men.png') }}" class="w-100 category-image" alt="Men">

                            @elseif(strtolower($category->name) == 'women')
                                <img src="{{ asset('images/women.png') }}" class="w-100 category-image" alt="Women">

                            @elseif(strtolower($category->name) == 'kids')
                                <img src="{{ asset('images/kid.png') }}" class="w-100 category-image" alt="Kids">

                            @else
                                <img src="{{ asset('images/default.jpg') }}" class="w-100 category-image" alt="Category">
                            @endif

                            <div class="category-overlay">
                                <h4 class="text-white fw-semibold">
                                    {{ $category->name }}
                                </h4>
                            </div>

                        </div>

                    </a>
                </div>
            @endforeach
        </div>

    </section>

    {{-- NEW ARRIVALS --}}
    <section class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold section-title">New Arrivals</h3>

            <a href="{{ route('shop.index') }}" class="view-all">
                View All →
            </a>
        </div>

        <div class="row g-4">
            @foreach($products as $product)
                <div class="col-6 col-md-3">

                    <div class="card product-card border-0 h-100">

                        <a href="{{ route('product.show', $product) }}">
                            <img src="{{ asset('storage/' . $product->mainImage?->image) }}" class="card-img-top product-image"
                                alt="{{ $product->name }}">
                        </a>

                        <div class="card-body text-center">
                            <h6 class="mb-2 fw-semibold">
                                <a href="{{ route('product.show', $product) }}" class="text-dark text-decoration-none">
                                    {{ $product->name }}
                                </a>
                            </h6>

                            @php $variant = $product->variants->first(); @endphp

                            @if($variant)
                                <p class="product-price mb-3">
                                    ${{ number_format($variant->sale_price ?? $variant->price, 2) }}
                                </p>
                            @endif

                            <a href="{{ route('product.show', $product) }}" class="btn btn-outline-orange btn-sm w-100">
                                View Product
                            </a>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    </section>

    {{-- MODERN STYLES --}}
    <style>
        /* BRAND COLOR */
        :root {
            --primary: #f97316;
        }

        /* HERO */
        .hero-image {
            height: 90vh;
            object-fit: cover;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to right,
                    rgba(0, 0, 0, 0.75),
                    rgba(0, 0, 0, 0.4));
        }

        /* SECTION TITLE */
        .section-title {
            color: #111;
        }

        .divider {
            width: 60px;
            height: 4px;
            background: var(--primary);
            margin: 12px auto 0;
            border-radius: 10px;
        }

        /* BUTTONS */
        .btn-orange {
            background: var(--primary);
            color: #fff;
            border: none;
            transition: .3s ease;
        }

        .btn-orange:hover {
            background: #ea580c;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(249, 115, 22, .4);
        }

        .btn-outline-orange {
            border: 1px solid var(--primary);
            color: var(--primary);
            transition: .3s ease;
        }

        .btn-outline-orange:hover {
            background: var(--primary);
            color: #fff;
        }

        /* CATEGORY CARD */
        .category-card {
            overflow: hidden;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, .08);
        }

        .category-image {
            height: 280px;
            object-fit: cover;
            transition: transform .5s ease;
        }

        .category-card:hover .category-image {
            transform: scale(1.1);
        }

        .category-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(to top,
                    rgba(0, 0, 0, .7),
                    rgba(0, 0, 0, .3));
        }

        /* PRODUCT CARD */
        .product-card {
            border-radius: 18px;
            overflow: hidden;
            transition: .3s ease;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .06);
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, .12);
        }

        .product-image {
            height: 260px;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }

        .product-price {
            font-weight: 600;
            color: var(--primary);
            font-size: 17px;
        }

        .view-all {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
        }

        .view-all:hover {
            text-decoration: underline;
        }
    </style>

@endsection