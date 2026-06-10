<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function show(Product $product)
    {
        // Load main product relations
        $product->load([
            'brand',
            'category.parent', // breadcrumb support
            'images',
            'variants.size',
            'variants.color',
            'reviews.user',
        ]);

        // 🔥 RELATED PRODUCTS (same category, exclude current)
        $relatedProducts = Product::with(['mainImage', 'variants'])
            ->where('status', 1)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(10)
            ->get();

        return view('frontend.shop.show', compact(
            'product',
            'relatedProducts'
        ));
    }
}
