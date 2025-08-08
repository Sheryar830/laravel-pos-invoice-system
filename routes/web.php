<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaypalController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\PrintBarcodeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PymenthistoryController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StripePaymentController;
use App\Http\Controllers\SubCategoryController; // ✅ Use correct case
use App\Http\Controllers\UnitsController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\VariantController;
use App\Http\Controllers\WarehouseController;

// Redirect root to login
Route::redirect('/', '/login');

// Admin dashboard (Blade)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'role:admin'])->name('dashboard'); // ✅ admin-only

// Breeze/Inertia profile routes (shared for any authenticated user)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Google OAuth
Route::get('auth/google', [SocialAuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback']);

require __DIR__.'/auth.php'; // Breeze auth

/**
 * =========================
 * Admin area (role = admin)
 * =========================
 */
Route::middleware(['auth', 'role:admin'])->group(function () {

    // Dashboard stats (AJAX)
    Route::get('/dashboard/stats', [App\Http\Controllers\DashboardController::class, 'stats'])
        ->name('dashboard.stats');

    // Products
    Route::get('Product/list', [ProductController::class, 'index'])->name('product.list');
    Route::get('add/Product', [ProductController::class, 'index2'])->name('product.add');
    Route::post('add/Product', [ProductController::class, 'store'])->name('product.store');

    // Warehouses
    Route::get('warehouses', [WarehouseController::class, 'index'])->name('warehouses.list');
    Route::post('warehouses', [WarehouseController::class, 'store'])->name('warehouses.store');
    Route::put('warehouses/{id}', [WarehouseController::class, 'update'])->name('warehouses.update');
    Route::delete('warehouses/{id}', [WarehouseController::class, 'destroy'])->name('warehouses.destroy');

    // Categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories/store', [CategoryController::class, 'store'])->name('categories.store');
    Route::post('/categories/update/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::post('/categories/delete/{id}', [CategoryController::class, 'destroy'])->name('categories.delete');

    // Sub-categories (✅ class name fixed)
    Route::get('sub-categories', [SubCategoryController::class, 'index'])->name('sub-category.list');
    Route::post('sub-categories', [SubCategoryController::class, 'store'])->name('sub-category.store');
    Route::delete('sub-category/{id}', [SubCategoryController::class, 'destroy'])->name('sub-category.destroy');

    // Brands
    Route::get('brands', [BrandController::class, 'index'])->name('brand.list');
    Route::post('brands/store', [BrandController::class, 'store'])->name('brand.store');
    Route::delete('brands/delete/{id}', [BrandController::class, 'destroy'])->name('brand.delete');
    Route::put('/brands/update/{id}', [BrandController::class, 'update'])->name('brand.update');

    // Units
    Route::prefix('units')->group(function () {
        Route::get('/', [UnitsController::class, 'index'])->name('units.list');
        Route::post('/', [UnitsController::class, 'store'])->name('units.store');
        Route::put('/{id}', [UnitsController::class, 'update'])->name('units.update');
        Route::delete('/{id}', [UnitsController::class, 'destroy'])->name('units.destroy');
        Route::get('/{id}/edit', [UnitsController::class, 'edit'])->name('units.edit');
    });

    // Variants
    Route::prefix('variant')->group(function () {
        Route::get('/list', [VariantController::class, 'index'])->name('variant.list');
        Route::post('/store', [VariantController::class, 'store'])->name('variant.store');
        Route::put('/update/{id}', [VariantController::class, 'update'])->name('variant.update');
        Route::delete('/delete/{id}', [VariantController::class, 'destroy'])->name('variant.destroy');
        Route::get('/edit/{id}', [VariantController::class, 'edit'])->name('variant.edit');
    });

    // Customers
    Route::get('customers', [CustomerController::class, 'index'])->name('Customer.list');
    Route::post('customers/store', [CustomerController::class, 'store'])->name('Customer.store');
    Route::put('customers/update/{id}', [CustomerController::class, 'update'])->name('Customer.update');
    Route::delete('customers/delete/{id}', [CustomerController::class, 'destroy'])->name('Customer.delete');

    // Print Barcode
    Route::get('PrintBarcode', [PrintBarcodeController::class, 'index'])->name('PrintBarcode.list');
    Route::get('/search-products-by-warehouse', [PrintBarcodeController::class, 'searchProducts']);

    // POS
    Route::get('/Pos', [PosController::class, 'index'])->name('Pos.list');
    Route::post('/Pos/products-by-category', [PosController::class, 'getProductsByCategory'])->name('pos.productsByCategory');
    Route::post('/Pos/search-product', [PosController::class, 'searchProducts'])->name('pos.searchProduct');
    Route::post('/pos/store-sale', [PosController::class, 'storeSale'])->name('pos.storeSale');

    // Invoices
    Route::get('/Invoice/create', [InvoiceController::class, 'index'])->name('Invoice.add');
    Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoice.store');
    Route::post('/Invoice/products-by-category', [InvoiceController::class, 'getProductsByCategory'])->name('invoice.productsByCategory');
    Route::post('/Invoice/search-product', [InvoiceController::class, 'searchProducts'])->name('invoice.searchProduct');
    Route::get('/Invoice/list', [InvoiceController::class, 'list'])->name('Invoice.list');


    // Stock
    Route::get('/Stock/list', [StockController::class, 'index'])->name('Stock.list');

    // Sales
    Route::get('/Sales', [SalesController::class, 'index'])->name('Sales.list');

    // Payment History
    Route::get('/payment-history', [PymenthistoryController::class, 'index'])->name('payment.history');
});

/**
 * =========================
 * User area (role = user)
 * =========================
 */
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');

    
});

 Route::get('/invoice/show/{id}', [InvoiceController::class, 'show'])->name('invoice.show');
    // Payments (PayPal / Stripe)
    Route::post('paypal/pay/{invoiceId}', [PaypalController::class, 'pay'])->name('paypal.pay');
    Route::get('paypal/success', [PaypalController::class, 'success'])->name('paypal.success');
    Route::get('paypal/cancel', [PaypalController::class, 'cancel'])->name('paypal.cancel');

    Route::get('/stripe/pay/{invoiceId}', [StripePaymentController::class, 'pay'])->name('stripe.pay');
    Route::get('/stripe/success', [StripePaymentController::class, 'success'])->name('stripe.success');
    Route::get('/stripe/cancel', [StripePaymentController::class, 'cancel'])->name('stripe.cancel');