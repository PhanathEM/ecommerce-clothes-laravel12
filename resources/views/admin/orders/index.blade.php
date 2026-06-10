@extends('admin.layouts.app')

@section('title', 'Orders')

@section('content')
<h2 class="mb-4">Orders</h2>

<table class="table table-bordered bg-white shadow-sm">
    <thead>
        <tr>
            <th>#</th>
            <th>Order No</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
            <th width="120">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($orders as $order)
        <tr>
            <td>{{ $order->id }}</td>
            <td>{{ $order->order_number }}</td>
            <td>{{ $order->customer_name }}</td>
            <td>${{ number_format($order->total_amount, 2) }}</td>
            <td>
                <span class="badge bg-secondary text-uppercase">
                    {{ $order->status }}
                </span>
            </td>
            <td>{{ $order->created_at->format('d M Y') }}</td>
            <td>
                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-dark">
                    View
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $orders->links() }}
@endsection
