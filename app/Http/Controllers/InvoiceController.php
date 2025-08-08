<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index()
    {
        $categories = Category::where('status', true)->get();
        $products = Product::with('category', 'product_media')->get();
        $customers = Customer::get();
        return view('invoice.add', compact('categories', 'products', 'customers'));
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

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'items' => 'required|array|min:1',
        ]);

        DB::beginTransaction();

        try {
            $invoice = Invoice::create([
                'invoice_number' => 'INV-' . time(),
                'customer_id' => $request->customer_id,
                'subtotal' => collect($request->items)->sum(fn($i) => $i['total']),
                'tax' => $request->tax ?? 0,
                'shipping' => $request->shipping ?? 0,
                'discount' => $request->discount ?? 0,
                'round_off' => $request->round_off ?? 0,
                'total' => 0, // will update below
                'status' => 'UNPAID',
            ]);

            // Save Items
            foreach ($request->items as $item) {
                $invoice->items()->create([
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $item['total'],
                ]);
            }

            // Calculate total with all charges
            $subtotal = $invoice->subtotal;
            $discount = $request->discount_type === 'percentage'
                ? $subtotal * ($request->discount / 100)
                : $request->discount;

            $total = $subtotal + $request->shipping + $request->tax + ($request->round_off ?? 0) - $discount;
            $invoice->total = $total;
            $invoice->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            \Log::error('Invoice Save Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json(['error' => 'Something went wrong.'], 500);
        }
    }

    public function show($id)
{
    $invoice = Invoice::with(['items', 'customer'])->findOrFail($id);

    $subtotal = $invoice->subtotal ?? 0;
    $shipping = $invoice->shipping ?? 0;
    $tax = $invoice->tax ?? 0;
    $discount = $invoice->discount ?? 0;
    
    $total = $invoice->total ?? 0;

    return view('invoice.show', compact('invoice', 'subtotal', 'shipping', 'tax', 'discount',  'total'));
}

   public function list()
{
    $invoices = Invoice::with('customer')->latest()->paginate(10); // paginate with customer relationship
    return view('invoice.list', compact('invoices'));
}
}
