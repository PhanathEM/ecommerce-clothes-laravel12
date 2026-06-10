<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductVariantController extends Controller
{
    public function index(Product $product)
    {
        $variants = $product->variants()->with(['size', 'color'])->get();
        return view('admin.products.variants.index', compact('product', 'variants'));
    }

    public function create(Product $product)
    {
        $sizes  = Size::all();
        $colors = Color::all();
        return view('admin.products.variants.create', compact('product', 'sizes', 'colors'));
    }

    public function store(Request $request, Product $product)
    {
        ProductVariant::create([
            'product_id' => $product->id,
            'size_id'    => $request->size_id,
            'color_id'   => $request->color_id,
            'price'      => $request->price,
            'sale_price' => $request->sale_price,
            'stock'      => $request->stock,
            'sku'        => strtoupper(Str::random(12)),
        ]);

        return redirect()
            ->route('admin.products.variants.index', $product)
            ->with('success', 'Variant added successfully');
    }
}
