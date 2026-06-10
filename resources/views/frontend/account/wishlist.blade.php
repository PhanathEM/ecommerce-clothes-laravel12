@extends('frontend.layouts.app')

@section('title', 'My Wishlist')

@section('content')
<div class="container my-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">My Wishlist</h2>
        <span class="text-muted">{{ $items->count() }} items</span>
    </div>

    @if($items->count() === 0)
        <div class="text-center py-5">
            <i class="bi bi-heart fs-1 text-muted"></i>
            <p class="mt-3 text-muted">Your wishlist is empty.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-dark">
                Continue Shopping
            </a>
        </div>
    @else

    <div class="row g-4">
        @foreach($items as $item)
        <div class="col-6 col-md-4 col-lg-3">

            <div class="card wishlist-card h-100 border-0 shadow-sm">

                {{-- Product Image --}}
                <div class="position-relative">
                    <a href="{{ route('product.show', $item->product) }}">
                        <img
                            src="{{ asset('storage/' . $item->product->mainImage?->image) }}"
                            class="card-img-top wishlist-image"
                            alt="{{ $item->product->name }}"
                        >
                    </a>

                    {{-- Remove Button --}}
                    <form method="POST"
                          action="{{ route('wishlist.toggle', $item->product) }}"
                          class="position-absolute top-0 end-0 m-2">
                        @csrf
                        <button class="btn btn-light btn-sm rounded-circle shadow-sm"
                                title="Remove from wishlist">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </form>
                </div>

                {{-- Product Info --}}
                <div class="card-body text-center">
                    <h6 class="card-title mb-2">
                        <a href="{{ route('product.show', $item->product) }}"
                           class="text-decoration-none text-dark">
                            {{ $item->product->name }}
                        </a>
                    </h6>

                    {{-- Price --}}
                    @php
                        $variant = $item->product->variants->first();
                    @endphp

                    @if($variant)
                        <p class="mb-3 fw-semibold">
                            ${{ number_format($variant->sale_price ?? $variant->price, 2) }}
                        </p>
                    @endif

                    <a href="{{ route('product.show', $item->product) }}"
                       class="btn btn-outline-dark btn-sm w-100">
                        View Product
                    </a>
                </div>

            </div>

        </div>
        @endforeach
    </div>

    @endif
</div>

{{-- Extra Styles --}}
<style>
    .wishlist-image {
        height: 240px;
        object-fit: cover;
        transition: transform .3s ease;
    }

    .wishlist-card:hover .wishlist-image {
        transform: scale(1.05);
    }
</style>
@endsection
