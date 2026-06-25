<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class ProductCategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.categories', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
        'name' => 'required|string|unique:categories,name'
    ]);

        Category::create([
        'name' => $request->name
    ]);

        return back()->with('success', 'Category added');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Category deleted');
    }
}

?>