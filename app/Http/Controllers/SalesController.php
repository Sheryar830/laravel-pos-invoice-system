<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
class SalesController extends Controller
{
    public function index()
{
    $sales = Sale::with(['customer', 'user', 'items.product'])->latest()->get();

    return view('sales.index', compact('sales'));
}
}
