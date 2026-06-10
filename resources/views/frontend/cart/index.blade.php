@extends('frontend.layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="container my-5">
    <h2 class="mb-4">Shopping Cart</h2>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(count($cart) === 0)
    <p>Your cart is empty.</p>
    @else
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Product</th>
                <th>Size</th>
                <th>Color</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp

            @foreach($cart as $variantId => $item)
            @php
            $total = $item['price'] * $item['quantity'];
            $grandTotal += $total;
            @endphp
            <tr>
                <td>{{ $item['name'] }}</td>
                <td>{{ $item['size'] }}</td>
                <td>{{ $item['color'] }}</td>
                <td>${{ number_format($item['price'], 2) }}</td>
                <td>{{ $item['quantity'] }}</td>
                <td>${{ number_format($total, 2) }}</td>
                <td>
                    <a href="{{ route('cart.remove', $variantId) }}" class="btn btn-sm btn-danger">
                        Remove
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="text-end">
        <h4>Grand Total: ${{ number_format($grandTotal, 2) }}</h4>

        <a href="{{ route('checkout.index') }}" class="btn btn-dark btn-lg mt-3">
            Proceed to Checkout
        </a>

    </div>
    @endif
</div>
@endsection
