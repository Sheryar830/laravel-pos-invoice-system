<?php

namespace App\Http\Controllers;

use App\Models\VariantAttribute;
use Illuminate\Http\Request;

class VariantController extends Controller
{
    public function index()
    {
        $variants = VariantAttribute::latest()->get();
        return view('variant.list', compact('variants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'values' => 'required|string',
        ]);

        VariantAttribute::create([
            'name' => $request->name,
            'values' => $request->values,
            'status' => $request->has('status') ? 1 : 0,
        ]);

        return redirect()->back()->with('success', 'Variant added successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'values' => 'required|string',
        ]);

        $variant = VariantAttribute::findOrFail($id);
        $variant->update([
            'name' => $request->name,
            'values' => $request->values,
            'status' => $request->has('status') ? 1 : 0,
        ]);

        return redirect()->back()->with('success', 'Variant updated successfully.');
    }

    public function destroy($id)
    {
        VariantAttribute::destroy($id);
        return redirect()->back()->with('success', 'Variant deleted successfully.');
    }

    public function edit($id)
    {
        return response()->json(VariantAttribute::findOrFail($id));
    }
}