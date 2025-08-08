<?php

namespace App\Http\Controllers;

use App\Models\InvoicePayment;
use Illuminate\Http\Request;

class PymenthistoryController extends Controller
{
    public function index()
    {
        $payments = InvoicePayment::orderBy('payment_date', 'desc')->get();
        return view('payment-history.list', compact('payments'));
    }
}
