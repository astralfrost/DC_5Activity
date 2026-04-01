<?php

use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Dashboard
Route::get('/', function () {
    return Inertia::render('Dashboard', [
        'stats' => [
            'products' => \App\Models\Product::count(),
            'suppliers' => \App\Models\Supplier::count(),
            'low_stock' => \App\Models\Inventory::where('quantity', '<=', 'minimum_stock')->count(),
        ]
    ]);
})->name('dashboard');

// Resource routes
Route::resource('suppliers', SupplierController::class);
Route::resource('products', ProductController::class);
Route::resource('inventories', InventoryController::class)->only(['index', 'edit', 'update']);