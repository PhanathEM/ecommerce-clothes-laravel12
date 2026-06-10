@extends('frontend.layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="container my-5">
    <h2 class="mb-4">My Orders</h2>

    @if($orders->count() === 0)
    <p>You have no orders yet.</p>
    @else
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Order No</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th width="120">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>{{ $order->order_number }}</td>
                <td>${{ number_format($order->total_amount, 2) }}</td>
                <td>
                    <span class="badge bg-secondary">
                        {{ ucfirst($order->status) }}
                    </span>
                </td>
                <td>{{ $order->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('user.orders.show', $order) }}" class="btn btn-sm btn-dark">
                        View
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $orders->links() }}
    @endif
</div>
@endsection
