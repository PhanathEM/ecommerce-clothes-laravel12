@extends('frontend.layouts.app')

@section('title', $product->name)

@section('content')
    <div id="productPage" data-variants='@json($product->variants)'>
        <div class="container my-4">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb bg-transparent p-0 small align-items-center">
                    <li class="breadcrumb-item fw-semibold">
                        <a href="{{ route('home') }}" class="text-decoration-none text-dark">
                            Home
                        </a>
                    </li>

                    @if($product->category?->parent)
                        <li class="breadcrumb-item fw-semibold">
                            <a href="{{ route('shop.index', ['category' => $product->category->parent->id]) }}"
                                class="text-decoration-none text-dark">
                                {{ $product->category->parent->name }}
                            </a>
                        </li>
                    @endif

                    @if($product->category)
                        <li class="breadcrumb-item fw-semibold">
                            <a href="{{ route('shop.index', ['category' => $product->category->id]) }}"
                                class="text-decoration-none text-dark">
                                {{ $product->category->name }}
                            </a>
                        </li>
                    @endif

                    <li class="breadcrumb-item active">
                        {{ $product->name }}
                    </li>
                </ol>
            </nav>

            <div class="row">
                {{-- Images --}}
                <div class="col-md-6">

                    {{-- Main Image --}}
                    <div class="border mb-3">
                        <img id="mainImage" src="{{ asset('storage/' . $product->mainImage?->image) }}"
                            class="img-fluid w-100">
                    </div>

                    {{-- Gallery --}}
                    <div class="d-flex gap-2">
                        @foreach($product->images as $img)
                            <img src="{{ asset('storage/' . $img->image) }}" class="img-thumbnail"
                                style="width: 80px; cursor: pointer;"
                                onclick="document.getElementById('mainImage').src=this.src">
                        @endforeach
                    </div>

                </div>

                {{-- Details --}}
                <div class="col-md-6">
                    <h2>{{ $product->name }}</h2>
                    <p>{{ $product->description }}</p>
                    <p class="text-muted"><strong>Brand:</strong> {{ $product->brand->name ?? 'N/A' }}</p>

                    {{-- Price --}}
                    <h4 id="price" class="text-danger mb-3">
                        Select size & color
                    </h4>

                    <form method="POST" action="{{ route('cart.add') }}">
                        @csrf

                        {{-- Hidden --}}
                        <input type="hidden" name="variant_id" id="variant_id">
                        <input type="hidden" name="quantity" value="1">

                        {{-- SIZE --}}
                        <div class="mb-3">
                            <strong>Size:</strong>
                            @foreach($product->variants->pluck('size')->unique('id') as $size)
                                <button type="button" class="btn btn-outline-dark btn-sm size-btn" data-size="{{ $size->id }}">
                                    {{ $size->name }}
                                </button>
                            @endforeach
                        </div>

                        {{-- COLOR --}}
                        <div class="mb-3">
                            <strong>Color:</strong>
                            @foreach($product->variants->pluck('color')->unique('id') as $color)
                                <button type="button" class="btn btn-outline-dark btn-sm color-btn"
                                    data-color="{{ $color->id }}">
                                    {{ $color->name }}
                                </button>
                            @endforeach
                        </div>

                        {{-- QUANTITY --}}
                        <div class="mb-4">
                            <label class="fw-semibold mb-2 d-block">Quantity</label>

                            <div class="qty-wrapper d-inline-flex align-items-center">

                                <button type="button" class="qty-btn" id="qtyMinus">−</button>

                                <input type="text" name="quantity" id="quantity" value="1" class="qty-input" readonly>

                                <button type="button" class="qty-btn" id="qtyPlus">+</button>

                            </div>
                        </div>


                        {{-- ADD TO CART --}}
                        <button type="submit" id="addToCartBtn" class="btn btn-dark" disabled>
                            Add to Cart
                        </button>

                    </form>

                    {{-- Wishlist --}}
                    <div class="mt-3">
                        @auth
                            <form method="POST" action="{{ route('wishlist.toggle', $product) }}">
                                @csrf
                                <button class="btn {{ $product->isWishlistedByUser() ? 'btn-danger' : 'btn-outline-danger' }}">
                                    {{ $product->isWishlistedByUser() ? 'Remove from Wishlist' : 'Add to Wishlist' }}
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline-danger">
                                Add to Wishlist
                            </a>
                        @endauth

                    </div>
                </div>
            </div>

            {{-- Reviews --}}
            <hr class="my-5">

            <h4>Reviews (⭐ {{ $product->averageRating() ?? 0 }})</h4>

            @forelse($product->reviews as $review)
                <div class="border p-3 mb-2">
                    <strong>{{ $review->user->name }}</strong>
                    <span>⭐ {{ $review->rating }}</span>
                    <p class="mb-0">{{ $review->comment }}</p>
                </div>
            @empty
                <p>No reviews yet.</p>
            @endforelse

            @auth
                <form method="POST" action="{{ route('review.store', $product) }}" class="mt-4">
                    @csrf

                    <div class="mb-2">
                        <label>Rating</label>
                        <select name="rating" class="form-control" required>
                            @for($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="mb-2">
                        <label>Comment</label>
                        <textarea name="comment" class="form-control" rows="3"></textarea>
                    </div>

                    <button class="btn btn-dark">
                        Submit Review
                    </button>
                </form>
            @else
                <p class="mt-3">
                    <a href="{{ route('login') }}">Login</a> to write a review.
                </p>
            @endauth

            {{-- RELATED PRODUCTS --}}
            @if($relatedProducts->count())
                <hr class="my-5">

                <div class="mb-4">
                    <h4 class="fw-semibold mb-3">
                        Related Products
                    </h4>

                    <div class="row row-cols-2 row-cols-md-5 g-3">

                        @foreach($relatedProducts as $related)
                            <div class="col">
                                <a href="{{ route('product.show', $related) }}" class="text-decoration-none text-dark">

                                    <div class="product-card">

                                        {{-- IMAGE --}}
                                        <div class="product-image">
                                            <img src="{{ asset('storage/' . $related->mainImage?->image) }}"
                                                alt="{{ $related->name }}">
                                        </div>

                                        {{-- INFO --}}
                                        <div class="product-info">
                                            <div class="product-title">
                                                {{ $related->name }}
                                            </div>

                                            @php
                                                $minPrice = $related->variants->min('price');
                                            @endphp

                                            <div class="product-price">
                                                ${{ number_format($minPrice, 2) }}
                                            </div>

                                            <div class="product-rating">
                                                ⭐⭐⭐⭐⭐
                                                <span class="text-muted">
                                                    ({{ $related->reviews_count ?? 0 }})
                                                </span>
                                            </div>
                                        </div>

                                    </div>
                                </a>
                            </div>
                        @endforeach

                    </div>
                </div>
            @endif

        </div>
        <style>
            :root {
                --primary: #f97316;
                --primary-dark: #ea580c;
                --primary-light: #fff7ed;
            }

            /* Breadcrumb */
            .breadcrumb a:hover {
                color: var(--primary) !important;
            }

            /* Price */
            #price {
                color: var(--primary) !important;
                font-weight: 600;
            }

            /* Size & Color Buttons */
            .size-btn,
            .color-btn {
                border-color: var(--primary);
                color: var(--primary);
            }

            .size-btn:hover,
            .color-btn:hover {
                background-color: var(--primary);
                color: #fff;
            }

            .size-btn.active,
            .color-btn.active {
                background-color: var(--primary);
                color: #fff;
                border-color: var(--primary);
            }

            /* Quantity buttons */
            #qtyMinus,
            #qtyPlus {
                border-color: var(--primary);
                color: var(--primary);
            }

            #qtyMinus:hover,
            #qtyPlus:hover {
                background-color: var(--primary);
                color: #fff;
            }

            /* Add to Cart */
            #addToCartBtn {
                background-color: var(--primary);
                border-color: var(--primary);
            }

            #addToCartBtn:hover {
                background-color: var(--primary-dark);
                border-color: var(--primary-dark);
            }

            #addToCartBtn:disabled {
                background-color: #ccc;
                border-color: #ccc;
            }

            /* Wishlist */
            .btn-outline-danger {
                border-color: var(--primary);
                color: var(--primary);
            }

            .btn-outline-danger:hover {
                background-color: var(--primary);
                color: #fff;
            }

            .btn-danger {
                background-color: var(--primary);
                border-color: var(--primary);
            }

            .btn-danger:hover {
                background-color: var(--primary-dark);
                border-color: var(--primary-dark);
            }

            /* Review section */
            .border {
                border-color: #eee !important;
            }

            .border.p-3:hover {
                border-color: var(--primary) !important;
                transition: 0.2s ease;
            }

            /* Review submit button */
            form button.btn-dark {
                background-color: var(--primary);
                border-color: var(--primary);
            }

            form button.btn-dark:hover {
                background-color: var(--primary-dark);
                border-color: var(--primary-dark);
            }

            .qty-wrapper {
                border: 1px solid #ddd;
                border-radius: 8px;
                overflow: hidden;
                background: #fff;
            }

            .qty-btn {
                background: #fff;
                border: none;
                width: 40px;
                height: 40px;
                font-size: 18px;
                font-weight: 600;
                transition: 0.2s;
            }

            .qty-btn:hover {
                background: var(--primary);
                color: #fff;
            }

            .qty-input {
                width: 50px;
                height: 40px;
                border: none;
                text-align: center;
                font-weight: 600;
                background: #fff;
            }
        </style>

        {{-- VARIANT SCRIPT --}}

        <script src="{{ asset('js/product.js') }}"></script>
    </div>
@endsection