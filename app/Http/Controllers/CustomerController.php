<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::all();
        return view('customer.list', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:customers,email',
            'phone'      => 'required|string',
            'address'    => 'required|string',
            'city'       => 'required|string',
            'state'      => 'required|string',
            'postal_code'=> 'required|string',
            'img'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $customer = new Customer($request->except('img'));

        if ($request->hasFile('img')) {
            $path = $request->file('img')->store('customers', 'public');
            $customer->img = $path;
        }

        $customer->save();

        return redirect()->route('Customer.list')->with('success', 'Customer added successfully!');
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:customers,email,' . $id,
            'phone'      => 'required|string',
            'address'    => 'required|string',
            'city'       => 'required|string',
            'state'      => 'required|string',
            'postal_code'=> 'required|string',
            'img'        => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $customer->fill($request->except('img'));

        if ($request->hasFile('img')) {
            if ($customer->img) {
                Storage::disk('public')->delete($customer->img);
            }
            $path = $request->file('img')->store('customers', 'public');
            $customer->img = $path;
        }

        $customer->save();

        return redirect()->route('Customer.list')->with('success', 'Customer updated successfully!');
    }

    public function destroy($id)
    {
        $customer = Customer::findOrFail($id);

        if ($customer->img) {
            Storage::disk('public')->delete($customer->img);
        }

        $customer->delete();

        return redirect()->route('Customer.list')->with('success', 'Customer deleted successfully!');
    }
}
