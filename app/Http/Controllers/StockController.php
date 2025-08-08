<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class StockController extends Controller
{
   public function index()
{
    
   $lowStockItems = DB::table('product_stocks')
    ->where('quantity', '<=', 10)
    ->get();

    return view('low-stock.list', compact('lowStockItems'));
}
}
