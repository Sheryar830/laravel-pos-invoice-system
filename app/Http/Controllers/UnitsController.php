<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitsController extends Controller
{
    public function index()
    {
        $units = Unit::latest()->get();
        return view('units.list', compact('units'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'required|string|max:10',
        ]);

        Unit::create([
            'name' => $request->name,
            'short_name' => $request->short_name,
            'status' => $request->has('status'),
        ]);

        return redirect()->back()->with('success', 'Unit added successfully.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'short_name' => 'required|string|max:10',
        ]);

        $unit = Unit::findOrFail($id);
        $unit->update([
            'name' => $request->name,
            'short_name' => $request->short_name,
            'status' => $request->has('status'),
        ]);

        return redirect()->back()->with('success', 'Unit updated successfully.');
    }

    public function destroy($id)
    {
        Unit::destroy($id);
        return redirect()->back()->with('success', 'Unit deleted successfully.');
    }
}
