@extends('admin.layouts.app')

@section('title', 'Reports & Analytics')

@section('content')
<h2 class="mb-4">Reports & Analytics</h2>

{{-- STATS --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Total Revenue</h6>
                <h4>${{ number_format($totalRevenue, 2) }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Total Orders</h6>
                <h4>{{ $totalOrders }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>Today Revenue</h6>
                <h4>${{ number_format($todayRevenue, 2) }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h6>This Month</h6>
                <h4>${{ number_format($monthlyRevenue, 2) }}</h4>
            </div>
        </div>
    </div>
</div>

{{-- CHART --}}
<div class="card mb-4">
    <div class="card-body">
        <h5>Sales (Last 7 Days)</h5>
        <canvas id="salesChart"></canvas>
    </div>
</div>

{{-- TOP PRODUCTS --}}
<div class="card">
    <div class="card-body">
        <h5>Top Selling Products</h5>

        <table class="table table-bordered mt-3">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Total Sold</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topProducts as $item)
                <tr>
                    <td>{{ $item->product->name ?? 'Deleted product' }}</td>
                    <td>{{ $item->total_sold }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Chart.js --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('salesChart');

    new Chart(ctx, {
        type: 'line'
        , data: {
            labels: {
                !!json_encode($salesData - > pluck('date')) !!
            }
            , datasets: [{
                label: 'Sales ($)'
                , data: {
                    !!json_encode($salesData - > pluck('total')) !!
                }
                , fill: true
                , tension: 0.4
            }]
        }
    });

</script>
@endsection
