@extends('frontend.layouts.app')

@section('title', 'Order Success')

@section('content')
<div class="container my-5 text-center">
    <h2 class="text-success">Thank You!</h2>
    <p>Your order has been placed successfully.</p>

    <h5>Order Number:</h5>
    <strong>{{ $order->order_number }}</strong>

    <p class="mt-3">
        Total Paid: ${{ number_format($order->total_amount, 2) }}
    </p>

    <a href="{{ route('shop.index') }}" class="btn btn-dark mt-3">
        Continue Shopping
    </a>
</div>
@endsection
