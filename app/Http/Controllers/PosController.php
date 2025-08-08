<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', true)->get();
        $products = Product::with('category', 'product_media')->get();
        $customers = Customer::get();
        return view('pos.list', compact('categories', 'products', 'customers'));
    }

    public function getProductsByCategory(Request $request)
    {
        $products = Product::with(['category', 'product_media'])

            ->when($request->category_id !== 'all', function ($q) use ($request) {
                $q->where('category_id', $request->category_id);
            })
            ->get();

        return response()->json($products);
    }

    public function searchProducts(Request $request)
    {
        $query = $request->search;

        $products = Product::with('category', 'product_media')

            ->where(function ($q) use ($query) {
                $q->where('name', 'LIKE', "%$query%")
                    ->orWhereHas('category', function ($q2) use ($query) {
                        $q2->where('name', 'LIKE', "%$query%");
                    });
            })
            ->get();

        return response()->json($products);
    }



    public function storeSale(Request $request)
    {
        try {
            $data = $request->validate([
                'customer_id' => 'nullable|exists:customers,id',
                'items' => 'required|array|min:1',
                'items.*.product_id' => 'required|exists:products,id',
                'items.*.quantity' => 'required|numeric|min:1',
                'items.*.price' => 'required|numeric',
                'tax' => 'nullable|numeric',
                'shipping' => 'nullable|numeric',
                'discount_type' => 'nullable|string',
                'discount_value' => 'nullable|numeric',
                'payment_method' => 'nullable|string',
            ]);

            DB::beginTransaction();

            $subtotal = collect($data['items'])->sum(function ($item) {
                return $item['quantity'] * $item['price'];
            });

            $discount = $data['discount_type'] === 'percentage'
                ? ($subtotal * $data['discount_value'] / 100)
                : ($data['discount_value'] ?? 0);

            $tax = $data['tax'] ?? 0;
            $shipping = $data['shipping'] ?? 0;

            $grandTotal = $subtotal + $tax + $shipping - $discount;

            $sale = \App\Models\Sale::create([
                'customer_id' => $data['customer_id'],
                'user_id' => auth()->id(),
                'warehouse_id' => 4,
                'invoice_number' => 'INV-' . now()->timestamp,
                'sale_date' => now(),
                'total' => $subtotal,
                'discount_type' => $data['discount_type'],
                'discount_value' => $data['discount_value'],
                'tax_amount' => $tax,
                'shipping_charge' => $shipping,
                'grand_total' => $grandTotal,
                'payment_status' => 'Paid',
                'payment_method' => $data['payment_method'] ?? 'cash',
                'status' => 'Completed',
            ]);

            foreach ($data['items'] as $item) {
                $sale->items()->create([
                    'product_id' => $item['product_id'],
                    'variant_id' => null, // Add if using
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);
            }

            \App\Models\Payment::create([
                'sale_id' => $sale->id,
                'amount' => $grandTotal,
                'payment_method' => $data['payment_method'] ?? 'cash',
                'transaction_id' => uniqid('TXN-'),
                'paid_on' => now()
            ]);

            DB::commit();

            return response()->json(['success' => true, 'message' => 'Sale completed.']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Sale Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Failed to process sale'], 500);
        }
    }
}
