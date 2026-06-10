<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalOrders   = Order::count();
        $totalRevenue  = Order::sum('total_amount');

        // Revenue last 7 days
        $revenueData = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as total')
            )
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $dates = $revenueData->pluck('date');
        $revenues = $revenueData->pluck('total');

        return view('admin.dashboard.index', compact(
            'totalProducts',
            'totalOrders',
            'totalRevenue',
            'dates',
            'revenues'
        ));
    }
}
