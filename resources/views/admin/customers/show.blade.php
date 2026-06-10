@extends('admin.layouts.app')

@section('title', 'Customer Details')

@section('content')
<h3 class="mb-3">{{ $user->name }}</h3>

<p>
    <strong>Email:</strong> {{ $user->email }} <br>
    <strong>Total Orders:</strong> {{ $user->orders->count() }}
</p>

<h5 class="mt-4">Orders</h5>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Order No</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($user->orders as $order)
        <tr>
            <td>{{ $order->order_number }}</td>
            <td>${{ number_format($order->total_amount, 2) }}</td>
            <td>{{ ucfirst($order->status) }}</td>
            <td>{{ $order->created_at->format('d M Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
