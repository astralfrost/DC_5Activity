<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PublicProductController extends Controller
{
    public function index()
    {
        $products = Product::with('supplier', 'inventory')->latest()->get();
        return response()->json($products);
    }

    public function show($id)
    {
        $product = Product::with('supplier', 'inventory')->find($id);
        
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }
        
        return response()->json($product);
    }
}