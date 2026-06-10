<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::whereNull('parent_id')
            ->where('status', 1)
            ->take(3)
            ->get();

        $products = Product::with('mainImage', 'variants')
            ->latest()
            ->take(8)
            ->get();

        return view('frontend.home.index', compact('categories', 'products'));
    }
}
