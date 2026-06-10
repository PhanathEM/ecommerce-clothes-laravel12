@extends('frontend.layouts.app')

@section('title', 'Shop')

@section('content')
    <hr>

    <div class="container my-4">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item fw-semibold">
                    <a href="{{ route('home') }}" class="text-decoration-none text-dark">Home</a>
                </li>
                <li class="breadcrumb-item active">Shop</li>
            </ol>
        </nav>

        <div class="row">

            {{-- ================= SIDEBAR (UNCHANGED) ================= --}}
            <div class="col-md-2">

                {{-- Categories --}}
                <div class="border p-3 mb-2">
                    <h6 class="mb-3">Categories</h6>
                    <ul class="list-unstyled">
                        @foreach($categories as $parent)
                            <li>
                                <a href="{{ route('shop.index', array_merge(request()->query(), ['category' => $parent->id])) }}"
                                    class="text-secondary text-decoration-none
                                                                       {{ request('category') == $parent->id ? 'text-danger' : '' }}">
                                    {{ $parent->name }}
                                </a>

                                @if($parent->children->count())
                                    <ul class="list-unstyled ms-3 mt-1">
                                        @foreach($parent->children as $child)
                                            <li>
                                                <a href="{{ route('shop.index', array_merge(request()->query(), ['category' => $child->id])) }}"
                                                    class="text-decoration-none
                                                                                                                               {{ request('category') == $child->id ? 'text-danger' : '' }}">
                                                    {{ $child->name }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @endforeach
                    </ul>

                    @if(request('category'))
                        <a href="{{ route('shop.index', array_merge(request()->query(), ['category' => null])) }}"
                            class="text-danger text-decoration-none d-block mt-2">
                            Clear category
                        </a>
                    @endif
                </div>

                {{-- Price --}}
                {{-- Price --}}
                <div class="border p-3 mb-2">
                    <h6 class="mb-3">Price Range</h6>

                    <ul class="list-unstyled price-filter">

                        <li>
                            <a href="{{ route('shop.index', array_merge(request()->query(), ['min' => 0, 'max' => 50])) }}"
                                class="{{ request('min') == 0 && request('max') == 50 ? 'active' : '' }}">
                                $0 – $50
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('shop.index', array_merge(request()->query(), ['min' => 50, 'max' => 100])) }}"
                                class="{{ request('min') == 50 && request('max') == 100 ? 'active' : '' }}">
                                $50 – $100
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('shop.index', array_merge(request()->query(), ['min' => 100, 'max' => 300])) }}"
                                class="{{ request('min') == 100 && request('max') == 300 ? 'active' : '' }}">
                                $100 – $300
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('shop.index', array_merge(request()->query(), ['min' => 300, 'max' => 600])) }}"
                                class="{{ request('min') == 300 && request('max') == 600 ? 'active' : '' }}">
                                $300 – $600
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('shop.index', array_merge(request()->query(), ['min' => 600, 'max' => 1000])) }}"
                                class="{{ request('min') == 600 && request('max') == 1000 ? 'active' : '' }}">
                                $600 – $1000
                            </a>
                        </li>

                    </ul>

                    @if(request('min') || request('max'))
                        <a href="{{ route('shop.index', request()->except(['min', 'max'])) }}"
                            class="text-danger text-decoration-none d-block mt-2">
                            Clear price
                        </a>
                    @endif
                </div>


                {{-- Size --}}
                <div class="border p-3 mb-2">
                    <h6 class="mb-3">Size</h6>

                    @foreach($sizes as $size)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" id="size{{ $size->id }}" {{ request('size') == $size->id ? 'checked' : '' }}
                                onclick="window.location.href='{{ route('shop.index', array_merge(request()->query(), ['size' => $size->id])) }}'">

                            <label class="form-check-label text-secondary" for="size{{ $size->id }}">
                                {{ $size->name }}
                            </label>
                        </div>
                    @endforeach

                    {{-- Clear Size --}}
                    @if(request('size'))
                        <a href="{{ route('shop.index', request()->except('size')) }}"
                            class="d-block mt-2 text-danger text-decoration-none">
                            Clear size
                        </a>
                    @endif
                </div>

                {{-- Color --}}
                <div class="border p-3">
                    <h6 class="mb-3">Color</h6>

                    <div class="d-flex flex-wrap gap-2">
                        @foreach($colors as $color)
                                    <a href="{{ route('shop.index', array_merge(request()->query(), ['color' => $color->id])) }}"
                                        class="rounded-circle" style="
                                    width: 28px;
                                    height: 28px;
                                    background: {{ $color->hex ?? '#ccc' }};
                                    display: inline-block;
                                    border: 2px solid {{ request('color') == $color->id ? '#000' : '#ddd' }};
                               " title="{{ $color->name }}">
                                    </a>
                        @endforeach
                    </div>

                    {{-- Clear Color --}}
                    @if(request('color'))
                        <a href="{{ route('shop.index', request()->except('color')) }}"
                            class="d-block mt-2 text-danger text-decoration-none">
                            Clear color
                        </a>
                    @endif
                </div>

            </div>

            {{-- ================= MAIN PRODUCTS ================= --}}
            <div class="col-md-10">

                <div class="row row-cols-2 row-cols-md-5 g-3">
                    @forelse($products as $product)
                        <div class="col">
                            <a href="{{ route('product.show', $product) }}" class="text-decoration-none text-dark">
                                <div class="product-card">
                                    <div class="product-image">
                                        <img src="{{ asset('storage/' . $product->mainImage?->image) }}"
                                            alt="{{ $product->name }}">
                                    </div>

                                    <div class="product-info">
                                        <div class="product-title">
                                            {{ $product->name }}
                                        </div>

                                        @php
                                            $minPrice = $product->variants->min('price');
                                        @endphp

                                        <div class="product-price">
                                            ${{ number_format($minPrice, 2) }}
                                        </div>

                                        <div class="product-rating">
                                            ⭐⭐⭐⭐⭐
                                            <span class="text-muted">
                                                ({{ $product->reviews_count ?? 0 }})
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @empty
                        <p>No products found.</p>
                    @endforelse
                </div>

                {{-- Main Pagination --}}
                @if ($products->hasPages())
                    <div class="mt-4 d-flex justify-content-between">

                        {{-- Previous --}}
                        <div>
                            @if ($products->onFirstPage())
                                <span class="btn disabled text-white" style="background:#f97316; opacity:0.5;">
                                    ← Previous
                                </span>
                            @else
                                <a href="{{ $products->previousPageUrl() }}" class="btn text-white" style="background:#f97316;">
                                    ← Previous
                                </a>
                            @endif
                        </div>

                        {{-- Next --}}
                        <div>
                            @if ($products->hasMorePages())
                                <a href="{{ $products->nextPageUrl() }}" class="btn text-white" style="background:#f97316;">
                                    Next →
                                </a>
                            @else
                                <span class="btn disabled text-white" style="background:#f97316; opacity:0.5;">
                                    Next →
                                </span>
                            @endif
                        </div>

                    </div>
                @endif


            </div>
        </div>
    </div>

    {{-- ================= POPULAR PRODUCTS ================= --}}
    @if($showPopular)
        <div class="container my-5">

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="fw-bold">Popular Products</h5>
            </div>

            <hr>

            <div class="row row-cols-2 row-cols-md-6 g-3">
                @forelse($popularProducts as $product)
                    <div class="col">
                        <a href="{{ route('product.show', $product) }}" class="text-decoration-none text-dark">
                            <div class="product-card">

                                <div class="product-image">
                                    <img src="{{ asset('storage/' . $product->mainImage?->image) }}" alt="{{ $product->name }}">
                                </div>

                                <div class="product-info">
                                    <div class="product-title">
                                        {{ $product->name }}
                                    </div>

                                    @php
                                        $minPrice = $product->variants->min('price');
                                    @endphp

                                    <div class="product-price">
                                        ${{ number_format($minPrice, 2) }}
                                    </div>

                                    <div class="product-rating">
                                        ⭐⭐⭐⭐⭐
                                        <span class="text-muted">
                                            ({{ $product->reviews_count ?? 0 }})
                                        </span>
                                    </div>
                                </div>

                            </div>
                        </a>
                    </div>
                @empty
                    <p class="text-muted">No popular products yet.</p>
                @endforelse
            </div>

            {{-- Popular Pagination --}}
            @if ($popularProducts->hasPages())
                <div class="mt-4 d-flex justify-content-between">

                    {{-- Previous --}}
                    <div>
                        @if ($popularProducts->onFirstPage())
                            <span class="btn text-white disabled" style="background:#f97316; opacity:0.5;">
                                ← Previous
                            </span>
                        @else
                            <a href="{{ $popularProducts->previousPageUrl() }}" class="btn text-white" style="background:#f97316;">
                                ← Previous
                            </a>
                        @endif
                    </div>

                    {{-- Next --}}
                    <div>
                        @if ($popularProducts->hasMorePages())
                            <a href="{{ $popularProducts->nextPageUrl() }}" class="btn text-white" style="background:#f97316;">
                                Next →
                            </a>
                        @else
                            <span class="btn text-white disabled" style="background:#f97316; opacity:0.5;">
                                Next →
                            </span>
                        @endif
                    </div>

                </div>
            @endif

        </div>
    @endif
    <style>
        .orange-btn {
            background: #f97316;
            color: white;
            border: none;
        }

        .orange-btn:hover {
            background: #ea580c;
            color: white;
        }
    </style>
@endsection