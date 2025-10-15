<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\FeatureGuideController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\RevenueController;

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');

// Test routes
Route::get('/users', [AuthController::class, 'showUsers'])->name('users.list');
Route::get('/switch-user/{userId}', [AuthController::class, 'switchUser'])->name('switch.user');

// Welcome/Landing Page
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// Feature Guide
Route::get('/features', [FeatureGuideController::class, 'index'])->name('features');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('permission:view_dashboard');

// Products
Route::resource('products', ProductController::class)->middleware('permission:view_products,create_products,edit_products,delete_products');
Route::post('/products/export', [ProductController::class, 'export'])->name('products.export')->middleware('permission:export_data');

// Categories
Route::resource('categories', CategoryController::class)->middleware('permission:view_categories,create_categories,edit_categories,delete_categories');

// API routes for POS - Protected by authentication and rate limiting
Route::get('/api/products', [ProductController::class, 'apiIndex'])->middleware(['auth', 'throttle:60,1']);
Route::get('/api/categories', [CategoryController::class, 'apiIndex'])->middleware(['auth', 'throttle:60,1']);

// Customers
Route::resource('customers', CustomerController::class)->middleware('permission:view_customers,create_customers,edit_customers,delete_customers');

// Sales - IMPORTANT: process route must come BEFORE resource routes
Route::post('/sales/process', [SaleController::class, 'processSale'])->name('sales.process')->middleware('permission:create_sales');
Route::get('/pos', [SaleController::class, 'pos'])->name('pos')->middleware('permission:access_pos');
Route::resource('sales', SaleController::class)->middleware('permission:view_sales,create_sales,edit_sales,delete_sales');

// Invoices - DISABLED for Battery Store Mode
// Route::resource('invoices', InvoiceController::class)->middleware('permission:view_invoices,create_invoices,edit_invoices,delete_invoices');
// Route::patch('/invoices/{invoice}/status', [InvoiceController::class, 'updateStatus'])->name('invoices.update-status')->middleware('permission:mark_paid');
// Route::post('/invoices/export', [InvoiceController::class, 'export'])->name('invoices.export')->middleware('permission:export_data');
// Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'generatePdf'])->name('invoices.pdf')->middleware('permission:view_invoices');
// Route::get('/invoices/{invoice}/view-pdf', [InvoiceController::class, 'viewPdf'])->name('invoices.view-pdf')->middleware('permission:view_invoices');
// Route::post('/invoices/{invoice}/send-email', [InvoiceController::class, 'sendEmail'])->name('invoices.send-email')->middleware('permission:send_invoices');

// Reports
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index')->middleware('permission:view_reports');
Route::post('/reports/export', [ReportController::class, 'export'])->name('reports.export')->middleware('permission:export_data');

// Revenue & Profit Management
Route::get('/revenue', [RevenueController::class, 'index'])->name('revenue.index')->middleware('permission:view_revenue');
Route::get('/revenue/export', [RevenueController::class, 'export'])->name('revenue.export')->middleware('permission:export_revenue');

// Stock Management
Route::get('/stock', [StockController::class, 'index'])->name('stock.index')->middleware('permission:view_stock');
Route::get('/stock/receive', [StockController::class, 'create'])->name('stock.receive')->middleware('permission:receive_stock');
Route::post('/stock/receive', [StockController::class, 'receive'])->name('stock.receive.store')->middleware('permission:receive_stock');
Route::get('/stock/products/{product}/batches', [StockController::class, 'showBatches'])->name('stock.batches')->middleware('permission:manage_batches');
Route::get('/stock/batches/{batch}', [StockController::class, 'showBatch'])->name('stock.batch.show')->middleware('permission:manage_batches');
Route::get('/api/stock/products/{product}', [StockController::class, 'getProductDetails'])->name('stock.product.details')->middleware('permission:view_stock');
Route::post('/api/stock/products/{product}/suggested-price', [StockController::class, 'updateSuggestedPrice'])->name('stock.product.suggested-price')->middleware('permission:update_suggested_prices');

// Test RBAC route
Route::get('/test-rbac', function () {
    return response()->json([
        'message' => 'RBAC test route accessible',
        'user' => auth()->user() ? auth()->user()->name : 'Not authenticated',
        'roles' => auth()->user() ? auth()->user()->roles->pluck('name') : [],
        'permissions' => auth()->user() ? auth()->user()->getAllPermissions()->pluck('name') : [],
    ]);
})->name('test.rbac');

// Debug headers route
Route::get('/debug-headers', function () {
    return response()->json([
        'headers' => request()->headers->all(),
        'is_secure' => request()->secure(),
        'scheme' => request()->getScheme(),
        'port' => request()->getPort(),
        'url' => request()->url(),
        'full_url' => request()->fullUrl(),
    ]);
})->name('debug.headers');

// RBAC Routes (protected by admin role)
Route::middleware(['role:super_admin,admin'])->group(function () {
    Route::resource('roles', RoleController::class);
    Route::resource('users', UserController::class);
});
