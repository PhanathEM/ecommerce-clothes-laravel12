@extends('admin.layouts.app')

@section('title', 'Order Details')

@section('content')
<h3 class="mb-4">Order: {{ $order->order_number }}</h3>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">

    {{-- Order Info --}}
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-body">
                <h6>Customer</h6>
                <p>
                    {{ $order->customer_name }}<br>
                    {{ $order->email }}<br>
                    {{ $order->phone }}
                </p>

                <h6>Address</h6>
                <p>
                    {{ $order->address }}<br>
                    {{ $order->city }}, {{ $order->country }}
                </p>

                <h6>Total</h6>
                <strong>${{ number_format($order->total_amount, 2) }}</strong>
            </div>
        </div>

        {{-- Update Status --}}
        <div class="card">
            <div class="card-body">
                <h6>Order Status</h6>

                <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                    @csrf
                    @method('PATCH')

                    <select name="status" class="form-control mb-3">
                        <option value="pending" @selected($order->status === 'pending')>Pending</option>
                        <option value="processing" @selected($order->status === 'processing')>Processing</option>
                        <option value="completed" @selected($order->status === 'completed')>Completed</option>
                        <option value="cancelled" @selected($order->status === 'cancelled')>Cancelled</option>
                    </select>

                    <button class="btn btn-dark w-100">
                        Update Status
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Order Items --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h6>Order Items</h6>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Size</th>
                            <th>Color</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Total</th>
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
                            <td>
                                ${{ number_format($item->price * $item->quantity, 2) }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
