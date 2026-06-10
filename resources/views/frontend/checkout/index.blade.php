@extends('frontend.layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container my-5">
    <h2 class="mb-4">Checkout</h2>

    <div class="row">
        {{-- Form --}}
        <div class="col-md-7">
            <form method="POST" action="{{ route('checkout.store') }}">
                @csrf

                <div class="mb-3">
                    <label>Full Name</label>
                    <input type="text" name="customer_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Address</label>
                    <textarea name="address" class="form-control" required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>City</label>
                        <input type="text" name="city" class="form-control" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Country</label>
                        <input type="text" name="country" class="form-control" required>
                    </div>
                </div>

                <button class="btn btn-dark btn-lg">
                    Place Order
                </button>
            </form>
        </div>

        {{-- Summary --}}
        <div class="col-md-5">
            <div class="border p-4">
                <h5>Order Summary</h5>

                @php $total = 0; @endphp
                @foreach($cart as $item)
                @php $total += $item['price'] * $item['quantity']; @endphp
                <div class="d-flex justify-content-between">
                    <span>{{ $item['name'] }} (x{{ $item['quantity'] }})</span>
                    <span>${{ number_format($item['price'], 2) }}</span>
                </div>
                @endforeach

                <hr>

                <h5>Total: ${{ number_format($total, 2) }}</h5>
            </div>
        </div>
    </div>
</div>
@endsection
