@extends('admin.layouts.app')

@section('title', 'Customers')

@section('content')
<h2 class="mb-4">Customers</h2>

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Total Orders</th>
            <th>Total Spent</th>
            <th width="120">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($customers as $customer)
        <tr>
            <td>{{ $customer->name }}</td>
            <td>{{ $customer->email }}</td>
            <td>{{ $customer->orders_count }}</td>
            <td>${{ number_format($customer->orders_sum_total_amount ?? 0, 2) }}</td>
            <td>
                <a href="{{ route('admin.customers.show', $customer) }}"
                   class="btn btn-sm btn-dark">
                    View
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
