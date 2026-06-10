<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator; // ✅ ADD THIS
use App\Models\Wishlist;
use App\Models\Category;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // ✅ IMPORTANT: Use Bootstrap 5 pagination
        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {

            // 🛒 Cart count (session)
            $cart = session('cart', []);
            $cartCount = collect($cart)->sum('quantity');

            // ❤️ Wishlist count (database)
            $wishlistCount = 0;
            if (auth()->check()) {
                $wishlistCount = Wishlist::where('user_id', auth()->id())->count();
            }

            // 📂 Menu Categories (parent only)
            $menuCategories = Category::whereNull('parent_id')
                ->where('status', 1)
                ->with('children')
                ->get();

            $view->with([
                'cartCount'      => $cartCount,
                'wishlistCount'  => $wishlistCount,
                'menuCategories' => $menuCategories,
            ]);
        });
    }
}
