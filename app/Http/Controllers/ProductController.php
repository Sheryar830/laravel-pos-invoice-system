<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductMedia;
use App\Models\ProductStock;
use App\Models\ProductVariant;
use App\Models\SubCategory;
use App\Models\Brand;
use App\Models\Tax;
use App\Models\Unit;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'brand', 'unit', 'stock'])->latest()->get();
        return view('product.list', compact('products'));
    }


    public function index2()
    {
        $warehouses = Warehouse::all();
        $categories = Category::all();
        $subcategories = SubCategory::all();
        $brands = Brand::all();
        $units = Unit::all();
        $taxes = Tax::all();

        return view('product.add', compact(
            'warehouses',
            'categories',
            'subcategories',
            'brands',
            'units',
            'taxes'
        ));
    }


    public function store(Request $request)
    {
        // Step 1: Validate input

        //dd($request->all());

        $request->validate([
            'warehouse_id' => 'required|exists:warehouses,id',
            'name' => 'required|string|max:255',
            'slug' => 'required|unique:products,slug',
            'selling_type' => 'required|string',
            'category_id' => 'required|exists:categories,id',
        'sub_category_id' => 'nullable|exists:sub_categories,id',
            'brand_id' => 'required|exists:brands,id',
            'unit_id' => 'required|exists:units,id',
            'barcode_symbology' => 'required|string',
            'item_barcode' => 'required|unique:products,item_barcode',
            'price' => 'required|numeric',
            'discount_type' => 'nullable|in:percentage,fixed',
            'discount_value' => 'nullable|numeric',
            'quantity_alert' => 'nullable|integer',
            'description' => 'nullable|string|max:1000',
            'tax_id' => 'nullable|exists:taxes,id',
            'quantity' => 'nullable|integer',

            // Variants and media
            'variant_attribute.*' => 'nullable|string',
            'variant_value.*' => 'nullable|string',
            'variant_sku.*' => 'nullable|string|distinct',
            'variant_price.*' => 'nullable|numeric',
            'variant_quantity.*' => 'nullable|integer',
            'variant_image.*' => 'nullable|image|mimes:jpg,jpeg,png',

            'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Step 2: Save Product
        $product = new Product();
        $product->warehouse_id = $request->warehouse_id;
        $product->name = $request->name;
        $product->slug = $request->slug;
        $product->selling_type = $request->selling_type;
        $product->category_id = $request->category_id;
        $product->sub_category_id = $request->sub_category_id;
        $product->brand_id = $request->brand_id;
        $product->unit_id = $request->unit_id;
        $product->barcode_symbology = $request->barcode_symbology;
        $product->item_barcode = $request->item_barcode;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->discount_type = $request->discount_type;
        $product->discount_value = $request->discount_value;
        $product->quantity_alert = $request->quantity_alert ?? 0;
        $product->tax_id = $request->tax_id;
        $product->save();

        // Step 3: Save product stock
        if ($request->filled('quantity')) {
            DB::table('product_stocks')->insert([
                'product_id' => $product->id,
                'warehouse_id' => $request->warehouse_id,
                'quantity' => $request->quantity,
                'alert_quantity' => $request->quantity_alert ?? 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Step 4: Save product media
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $image) {
                $filename = $image->store('product_images', 'public');
                DB::table('product_media')->insert([
                    'product_id' => $product->id,
                    'file_path' => $filename,
                    'is_primary' => $key === 0 ? true : false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Step 5: Save product variants
        if ($request->filled('variant_sku')) {
            foreach ($request->variant_sku as $index => $sku) {
                DB::table('product_variants')->insert([
                    'product_id' => $product->id,
                    'variant_attribute' => $request->variant_attribute[$index] ?? null,
                    'variant_value' => $request->variant_value[$index] ?? null,
                    'sku' => $sku,
                    'barcode' => null, // Add barcode input if you want
                    'price' => $request->variant_price[$index] ?? 0,
                    'quantity' => $request->variant_quantity[$index] ?? 0,
                    'image' => null, // Handle variant image upload if needed
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return redirect()->route('product.list')->with('success', 'Product created successfully.');
    }
}
