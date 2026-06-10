<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;

class UserOrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()
            ->orders()
            ->latest()
            ->paginate(10);

        return view('frontend.account.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // Security: user can only see own orders
        abort_if($order->user_id !== auth()->id(), 403);

        $order->load(['items.product', 'items.variant.size', 'items.variant.color']);

        return view('frontend.account.orders.show', compact('order'));
    }
}
