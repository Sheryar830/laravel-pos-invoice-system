<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class UserDashboardController extends Controller
{
 public function index(Request $request)
{
    $user = $request->user();

    // Build a base filter once, reuse for totals
    $base = Invoice::query();

    if (Schema::hasColumn('invoices', 'user_id')) {
        $base->where('invoices.user_id', $user->id);
    } elseif (Schema::hasColumn('customers', 'user_id')) {
        // requires Invoice model -> customer() relation
        $base->whereHas('customer', function ($cq) use ($user) {
            $cq->where('customers.user_id', $user->id);
        });
    } else {
        // no linking column exists; decide what to do
        // $base->whereRaw('1 = 0'); // show none
    }

    $invoices = (clone $base)
        ->latest('created_at')
        ->paginate(10)
        ->withQueryString();

    $totals = [
        'count'   => (clone $base)->count(),
        'paid'    => (clone $base)->where('status', 'PAID')->count(),
        'pending' => (clone $base)->where('status', 'PENDING')->count(),
        'sum'     => (clone $base)->sum('total'),
    ];

    return view('user.dashboard', compact('invoices', 'totals'));
}
}
