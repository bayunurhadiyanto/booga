<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', 1);

        // SEARCH
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // FILTER HARGA
        if ($request->price) {
            if ($request->price === '2000000-up') {
                $query->where('price', '>=', 2000000);
            } else {
                [$min, $max] = explode('-', $request->price);
                $query->whereBetween('price', [$min, $max]);
            }
        }

        $products = $query->latest()->get();

        return view('products.index', compact('products'));
    }

    public function show($id)
    {
        $product = Product::where('id', $id)
            ->where('is_active', 1)
            ->firstOrFail();

        return view('products.show', compact('product'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $product = new Product;
        $product->name = $request->name;
        $product->category_id = $request->category_id;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->description = $request->description;

        $colorsArray = array_map('trim', explode(',', $request->colors ?? ''));
        $product->colors = !empty($colorsArray) ? json_encode($colorsArray) : null;

        $product->sizes = $request->has('sizes') ? json_encode($request->sizes) : null;

        if ($request->hasFile('image')) {
            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->save();

        return redirect()->route('admin.dashboard')->with('success', 'Product added successfully');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        if ($product->image && file_exists(storage_path('app/public/' . $product->image))) {
            unlink(storage_path('app/public/' . $product->image));
        }

        $product->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Product deleted successfully');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $product->name = $request->name;
        $product->category_id = $request->category_id;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->description = $request->description;
        $product->is_active = (int) $request->is_active;

        $colorsArray = array_map('trim', explode(',', $request->colors ?? ''));
        $product->colors = !empty($colorsArray) ? json_encode($colorsArray) : null;

        $product->sizes = $request->has('sizes') ? json_encode($request->sizes) : null;

        if ($request->hasFile('image')) {
            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->save();

        return redirect()->route('admin.dashboard')->with('success', 'Product updated successfully');
    }
}