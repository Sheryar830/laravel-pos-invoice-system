<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class PrintBarcodeController extends Controller
{
    public function index()
    {
        $warehouses = Warehouse::all();
        return view('printBarcode.list', compact('warehouses'));
    }

   public function searchProducts(Request $request)
{
    $warehouseId = $request->warehouse_id;
    $keyword = $request->keyword;

   $products = Product::with('media')
    ->where('warehouse_id', $warehouseId)
    ->where(function ($q) use ($keyword) {
        $q->where('name', 'like', "%$keyword%")
          ->orWhere('item_barcode', 'like', "%$keyword%");
    })
    ->get();

$products->transform(function ($product) {
    return [
        'id' => $product->id,
        'name' => $product->name,
        'sku' => $product->item_barcode,
        'code' => $product->slug,
        'image' => $product->media->first() ? asset('storage/' . $product->media->first()->file_path) : asset('no-image.png')
    ];
});

return response()->json($products);

}

}
