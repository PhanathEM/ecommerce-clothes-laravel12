<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent')->latest()->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $parents = Category::whereNull('parent_id')->get();
        return view('admin.categories.create', compact('parents'));
    }

    public function store(Request $request)
    {
        Category::create([
            'name'      => $request->name,
            'slug'      => Str::slug($request->name),
            'parent_id' => $request->parent_id,
            'status'    => $request->status ?? true,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category created successfully');
    }

   public function edit(Category $category)
{
    $parents = Category::whereNull('parent_id')
        ->where('id', '!=', $category->id)
        ->get();

    return view('admin.categories.edit', compact('category', 'parents'));
}

public function update(Request $request, Category $category)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'status' => 'required|boolean',
        'parent_id' => 'nullable|exists:categories,id',
    ]);

    $category->update([
        'name' => $request->name,
        'slug' => \Str::slug($request->name),
        'parent_id' => $request->parent_id,
        'status' => $request->status,
    ]);

    return redirect()
        ->route('admin.categories.index')
        ->with('success', 'Category updated successfully');
}


    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Category deleted');
    }
}
