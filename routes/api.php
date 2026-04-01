<?php

use App\Http\Controllers\PublicProductController;
use Illuminate\Support\Facades\Route;

Route::get('/public/products', [PublicProductController::class, 'index']);
Route::get('/public/products/{id}', [PublicProductController::class, 'show']);