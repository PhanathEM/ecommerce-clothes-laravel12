<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | SIDEBAR DATA
        |--------------------------------------------------------------------------
        */
        $categories = Category::where('status', 1)
            ->with('children')
            ->whereNull('parent_id')
            ->get();

        $colors = Color::all();
        $sizes  = Size::all();

        /*
        |--------------------------------------------------------------------------
        | ⭐ POPULAR PRODUCTS (24 PER PAGE)
        | Uses different page name to avoid pagination conflict
        |--------------------------------------------------------------------------
        */
        $popularProducts = Product::with(['mainImage', 'variants'])
            ->where('status', 1)
            ->where('is_popular', 1)
            ->latest()
            ->paginate(24, ['*'], 'popular_page')
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | MAIN PRODUCTS (EXCLUDE POPULAR)
        |--------------------------------------------------------------------------
        */
        $products = Product::with(['mainImage', 'variants'])
            ->where('status', 1)
            ->where('is_popular', 0) // prevent duplicate

            // CATEGORY FILTER
            ->when($request->category, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('category_id', $request->category)
                      ->orWhereHas('category', function ($sub) use ($request) {
                          $sub->where('parent_id', $request->category);
                      });
                });
            })

            // COLOR FILTER
            ->when($request->color, function ($query) use ($request) {
                $query->whereHas('variants', function ($q) use ($request) {
                    $q->where('color_id', $request->color);
                });
            })

            // SIZE FILTER
            ->when($request->size, function ($query) use ($request) {
                $query->whereHas('variants', function ($q) use ($request) {
                    $q->where('size_id', $request->size);
                });
            })

            // PRICE FILTER
            ->when($request->min || $request->max, function ($query) use ($request) {
                $min = $request->min ?? 1;
                $max = $request->max ?? 100000;

                $query->whereHas('variants', function ($q) use ($min, $max) {
                    $q->whereBetween(
                        DB::raw('COALESCE(sale_price, price)'),
                        [$min, $max]
                    );
                });
            })

            // SEARCH
            ->when($request->q, function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->q . '%')
                      ->orWhereHas('brand', function ($b) use ($request) {
                          $b->where('name', 'like', '%' . $request->q . '%');
                      });
                });
            });

        /*
        |--------------------------------------------------------------------------
        | SORTING
        |--------------------------------------------------------------------------
        */
        if ($request->sort === 'price_asc') {
            $products->orderBy(
                DB::raw('(select min(price) from product_variants where product_variants.product_id = products.id)'),
                'asc'
            );
        } elseif ($request->sort === 'price_desc') {
            $products->orderBy(
                DB::raw('(select min(price) from product_variants where product_variants.product_id = products.id)'),
                'desc'
            );
        } else {
            $products->latest();
        }

        $products = $products->paginate(20)->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | SHOW POPULAR ONLY WHEN NOT FILTERING
        |--------------------------------------------------------------------------
        */
        $showPopular = !$request->category
            && !$request->color
            && !$request->size
            && !$request->min
            && !$request->max
            && !$request->q;

        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */
        return view('frontend.shop.index', compact(
            'products',
            'popularProducts',
            'categories',
            'colors',
            'sizes',
            'showPopular'
        ));
    }
}
