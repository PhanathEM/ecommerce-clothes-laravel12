<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ProductVariant;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('frontend.cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        // 1️⃣ Validate request
        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        // 2️⃣ Load variant
        $variant = ProductVariant::with(['product', 'size', 'color'])
            ->findOrFail($request->variant_id);

        // 3️⃣ STOCK CHECK (ONLY ONCE ✅)
        if ($variant->stock < $request->quantity) {
            return back()->with('error', 'Not enough stock available');
        }

        // 4️⃣ Get cart from session
        $cart = session()->get('cart', []);

        // 5️⃣ Add or update cart
        if (isset($cart[$variant->id])) {
            $cart[$variant->id]['quantity'] += $request->quantity;
        } else {
            $cart[$variant->id] = [
                'product_id' => $variant->product->id,
                'name'       => $variant->product->name,
                'size'       => $variant->size->name,
                'color'      => $variant->color->name,
                'price'      => $variant->sale_price ?? $variant->price,
                'quantity'   => $request->quantity,
            ];
        }

        // 6️⃣ Save cart
        session()->put('cart', $cart);

        // 7️⃣ Redirect
        return back()->with('success', 'Added to cart');
    }

    public function remove($variantId)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$variantId])) {
            unset($cart[$variantId]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Item removed');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->back()->with('success', 'Cart cleared');
    }
}
