<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (count($cart) === 0) {
            return redirect()->route('cart.index');
        }

        return view('frontend.checkout.index', compact('cart'));
    }

    public function store(Request $request)
    {
        $cart = session()->get('cart', []);

        if (count($cart) === 0) {
            return redirect()->route('cart.index');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $order = Order::create([
            'user_id'       => auth()->id(),
            'order_number'  => 'ORD-' . strtoupper(Str::random(8)),
            'customer_name' => $request->customer_name,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'address'       => $request->address,
            'city'          => $request->city,
            'country'       => $request->country,
            'total_amount'  => $total,
        ]);

        foreach ($cart as $variantId => $item) {
            OrderItem::create([
                'order_id'           => $order->id,
                'product_id'         => $item['product_id'],
                'product_variant_id' => $variantId,
                'price'              => $item['price'],
                'quantity'           => $item['quantity'],
            ]);
        }

        session()->forget('cart');

        // 🔥 REDIRECT TO STRIPE PAYMENT
        return redirect()->route('stripe.pay', $order);
    }

    public function success(Order $order)
    {
        return view('frontend.checkout.success', compact('order'));
    }
}
