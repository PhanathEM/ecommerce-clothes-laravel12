<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;

class ProductImageController extends Controller
{
    public function index(Product $product)
    {
        return view('admin.products.images.index', compact('product'));
    }

    public function store(Request $request, Product $product)
    {
        $request->validate([
            'images.*'   => 'required|image|max:2048',
            'main_image' => 'nullable|integer',
        ]);

        foreach ($request->file('images') as $index => $image) {
            $path = $image->store('products', 'public');

            ProductImage::create([
                'product_id' => $product->id,
                'image'      => $path,
                'is_main'    => ($request->main_image == $index),
            ]);
        }

        return back()->with('success', 'Images uploaded successfully');
    }

    public function destroy(ProductImage $image)
    {
        $image->delete();
        return back()->with('success', 'Image deleted');
    }
}
