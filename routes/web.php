<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

/* Frontend */
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\Frontend\ProductController as FrontProductController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\UserOrderController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\Frontend\ReviewController;
use App\Http\Controllers\Frontend\StripePaymentController;

/* Admin */
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductVariantController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\SettingController;

/* Auth / Profile */
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| FRONTEND (PUBLIC)
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('frontend.home.index');
})->name('home');

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/shop', [ShopController::class, 'index'])
    ->name('shop.index');

Route::get('/product/{product}', [FrontProductController::class, 'show'])
    ->name('product.show');

Route::get('/about', function () {
    return view('frontend.about.about');
})->name('about');

/*
|--------------------------------------------------------------------------
| CART (PUBLIC)
|--------------------------------------------------------------------------
*/

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/remove/{variantId}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

/*
|--------------------------------------------------------------------------
| AUTHENTICATED USER
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    | USER DASHBOARD
    */
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    /*
    | PROFILE
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    | CHECKOUT
    */
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])
        ->name('checkout.success');

    /*
    | USER ORDERS
    */
    Route::get('/my-orders', [UserOrderController::class, 'index'])
        ->name('user.orders.index');

    Route::get('/my-orders/{order}', [UserOrderController::class, 'show'])
        ->name('user.orders.show');

    /*
    | WISHLIST
    */
    Route::get('/wishlist', [WishlistController::class, 'index'])
        ->name('wishlist.index');

    Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])
        ->name('wishlist.toggle');

    /*
    | REVIEWS
    */
    Route::post('/product/{product}/review', [ReviewController::class, 'store'])
        ->name('review.store');

    /*
    | STRIPE PAYMENT
    */
    Route::prefix('payment')->group(function () {

        Route::get('stripe/{order}', [StripePaymentController::class, 'pay'])
            ->name('stripe.pay');

        Route::get('stripe/{order}/success', [StripePaymentController::class, 'success'])
            ->name('stripe.success');
    });
});

/*
|--------------------------------------------------------------------------
| ADMIN PANEL (AUTH + ADMIN)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        /*
        | ADMIN DASHBOARD
        */
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        /*
        | PRODUCTS
        */
        Route::resource('products', ProductController::class)
            ->except(['show']);

        /*
        | PRODUCT VARIANTS & IMAGES
        */
        Route::prefix('products/{product}')
            ->name('products.')
            ->group(function () {

                Route::get('variants', [ProductVariantController::class, 'index'])
                    ->name('variants.index');

                Route::get('variants/create', [ProductVariantController::class, 'create'])
                    ->name('variants.create');

                Route::post('variants', [ProductVariantController::class, 'store'])
                    ->name('variants.store');

                Route::get('images', [ProductImageController::class, 'index'])
                    ->name('images.index');

                Route::post('images', [ProductImageController::class, 'store'])
                    ->name('images.store');
            });

        Route::delete('products/images/{image}', [ProductImageController::class, 'destroy'])
            ->name('products.images.destroy');

        /*
        | ORDERS
        */
        Route::get('orders', [OrderController::class, 'index'])
            ->name('orders.index');

        Route::get('orders/{order}', [OrderController::class, 'show'])
            ->name('orders.show');

        Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])
            ->name('orders.status');

        /*
        | CATEGORIES & BRANDS
        */
        Route::resource('categories', CategoryController::class);
        Route::resource('brands', BrandController::class);

        /*
        | CUSTOMERS
        */
        Route::get('customers', [CustomerController::class, 'index'])
            ->name('customers.index');

        Route::get('customers/{user}', [CustomerController::class, 'show'])
            ->name('customers.show');

        /*
        | SETTINGS
        */
        Route::get('settings', [SettingController::class, 'index'])
            ->name('settings.index');

        Route::post('settings', [SettingController::class, 'update'])
            ->name('settings.update');

        /*
        | REPORTS
        */
        Route::get('reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::get('profile', function () {
            return view('admin.profile.profile');
        })->name('profile');

    });

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (BREEZE)
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
