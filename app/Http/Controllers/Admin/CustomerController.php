<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = User::withCount('orders')
            ->withSum('orders', 'total_amount')
            ->whereHas('orders')
            ->latest()
            ->get();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $user)
    {
        $user->load(['orders.items.product']);
        return view('admin.customers.show', compact('user'));
    }
}
