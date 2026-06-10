@extends('frontend.layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="container my-5">
    <h3 class="mb-3">Order {{ $order->order_number }}</h3>

    <p>
        <strong>Status:</strong> {{ ucfirst($order->status) }} <br>
        <strong>Total:</strong> ${{ number_format($order->total_amount, 2) }}
    </p>

    <table class="table table-bordered mt-4">
        <thead>
            <tr>
                <th>Product</th>
                <th>Size</th>
                <th>Color</th>
                <th>Price</th>
                <th>Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product->name }}</td>
                <td>{{ $item->variant->size->name }}</td>
                <td>{{ $item->variant->color->name }}</td>
                <td>${{ number_format($item->price, 2) }}</td>
                <td>{{ $item->quantity }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('user.orders.index') }}" class="btn btn-outline-dark mt-3">
        ← Back to Orders
    </a>
</div>
@endsection
