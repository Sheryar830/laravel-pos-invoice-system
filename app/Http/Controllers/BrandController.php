<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
     public function index(){
    $brands = Brand::all();
    return view('brand.list', compact('brands'));
}

    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'img' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $brand = new Brand();
    $brand->name = $request->name;
    $brand->slug = Str::slug($request->name);
    $brand->status = $request->has('status');

    if ($request->hasFile('img')) {
        $path = $request->file('img')->store('brands', 'public');
        $brand->img = $path;
    }

    $brand->save();

    return redirect()->route('brand.list')->with('success', 'Brand added successfully!');
}

public function destroy($id)
{
    $brand = Brand::findOrFail($id);
    if ($brand->img) {
        Storage::disk('public')->delete($brand->img);
    }
    $brand->delete();
    return back()->with('success', 'Brand deleted successfully!');
}


public function update(Request $request, $id)
{
    $brand = Brand::findOrFail($id);

    // Validate input
    $request->validate([
        'name' => 'required|string|max:255',
        'img' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // Update name
    $brand->name = $request->name;

    // Handle status checkbox (true/false)
    $brand->status = $request->has('status') ? 1 : 0;

    // Handle new image upload (optional)
    if ($request->hasFile('img')) {
        // Delete old image if exists
        if ($brand->img && Storage::exists('public/' . $brand->img)) {
            Storage::delete('public/' . $brand->img);
        }

        $file = $request->file('img');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('public/brands', $filename);
        $brand->img = 'brands/' . $filename;
    }

    $brand->save();

    return redirect()->back()->with('success', 'Brand updated successfully!');
}
}
