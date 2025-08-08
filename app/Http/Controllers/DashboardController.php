<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Customer;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductStock;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
class DashboardController extends Controller
{

     public function stats()
    {
        // ✅ Recent Sales (no images)
        $recentSales = InvoiceItem::select(
                'invoice_items.id',
                'invoice_items.product_name',
                'invoice_items.total',
                'invoices.status',
                'invoices.created_at as order_date'
            )
            ->join('invoices','invoices.id','=','invoice_items.invoice_id')
            ->orderByDesc('invoices.created_at')
            ->take(5)
            ->get()
            ->map(function ($row) {
                $row->date_text = Carbon::parse($row->order_date)->isToday()
                    ? 'Today'
                    : Carbon::parse($row->order_date)->format('d M Y');

                switch (strtoupper($row->status)) {
                    case 'PAID':
                        $row->badge_class = 'badge-success';
                        $row->badge_text  = 'Completed';
                        break;
                    case 'PENDING':
                        $row->badge_class = 'bg-purple';
                        $row->badge_text  = 'Processing';
                        break;
                    case 'CANCELLED':
                    case 'CANCELED':
                        $row->badge_class = 'badge-danger';
                        $row->badge_text  = 'Cancelled';
                        break;
                    default:
                        $row->badge_class = 'badge-cyan';
                        $row->badge_text  = 'Onhold';
                }
                return $row;
            });

        return response()->json([
            // First 4 cards
            'totalInvoices'   => Invoice::count(),
            'pendingInvoices' => Invoice::where('status', 'PENDING')->count(),
            'paidInvoices'    => Invoice::where('status', 'PAID')->count(),
            'totalSales'      => Invoice::where('status', 'PAID')->sum('total'),

            // Overall Information
            'invoiceCount'    => Invoice::count(),
            'customerCount'   => Customer::count(),
            'orderCount'      => InvoiceItem::count(),

            // Top Selling Products (with primary image path if you need it elsewhere)
            'topProducts' => InvoiceItem::select(
                    'invoice_items.product_id',
                    'invoice_items.product_name',
                    DB::raw('SUM(invoice_items.quantity) as total_quantity'),
                    DB::raw('SUM(invoice_items.total) as total_sales'),
                    'product_media.file_path'
                )
                ->leftJoin('product_media', function ($join) {
                    $join->on('invoice_items.product_id', '=', 'product_media.product_id')
                         ->where('product_media.is_primary', 1);
                })
                ->groupBy('invoice_items.product_id', 'invoice_items.product_name', 'product_media.file_path')
                ->orderByDesc('total_quantity')
                ->take(5)
                ->get(),

            // Low Stock Products
            'lowStockProducts' => ProductStock::select(
                    'product_stocks.product_id',
                    'product_stocks.quantity',
                    'products.name as product_name',
                    'product_media.file_path'
                )
                ->join('products', 'product_stocks.product_id', '=', 'products.id')
                ->leftJoin('product_media', function ($join) {
                    $join->on('product_stocks.product_id', '=', 'product_media.product_id')
                         ->where('product_media.is_primary', 1);
                })
                ->whereColumn('product_stocks.quantity', '<=', 'product_stocks.alert_quantity')
                ->orderBy('product_stocks.quantity', 'asc')
                ->take(5)
                ->get(),

            // ✅ Recent sales list (no images)
            'recentSales' => $recentSales,
        ]);
    }
}

