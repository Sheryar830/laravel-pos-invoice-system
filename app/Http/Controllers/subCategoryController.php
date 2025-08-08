<?php

namespace App\Http\Controllers;

use App\Models\SubCategory;
use App\Models\Category;
use Illuminate\Http\Request;

class SubCategoryController extends Controller
{
    public function index()
{
    $subcategories = SubCategory::with('category')->get();
    $categories = Category::where('status', true)->get();
    return view('sub-category.list', compact('subcategories', 'categories'));
}

   public function store(Request $request)
{
    $request->validate([
        'category_id' => 'required|exists:categories,id',
        'name' => 'required|string|max:255',
        'slug' => 'required|string|max:255|unique:sub_categories,slug',
    ]);

    // Convert checkbox "on" to integer
    $request->merge([
        'status' => $request->has('status') ? 1 : 0,
    ]);

    SubCategory::create($request->only(['category_id', 'name', 'slug', 'status']));

    return redirect()->back()->with('success', 'Sub category added successfully.');
}


public function destroy($id)
{
    SubCategory::findOrFail($id)->delete();

    return redirect()->back()->with('success', 'Sub category deleted successfully.');
}
}
