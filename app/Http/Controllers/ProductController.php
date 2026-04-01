<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('supplier', 'inventory')->latest()->get();
        return Inertia::render('Products/Index', ['products' => $products]);
    }

    public function create()
    {
        $suppliers = Supplier::all();
        return Inertia::render('Products/Create', ['suppliers' => $suppliers]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
        ]);

        $product = Product::create($request->all());
        
        // Create inventory record for the product
        $product->inventory()->create([
            'quantity' => 0,
            'minimum_stock' => 10,
            'maximum_stock' => 100,
            'location' => 'Warehouse',
        ]);

        return redirect()->route('products.index');
    }

    public function edit(Product $product)
    {
        $product->load('supplier', 'inventory');
        $suppliers = Supplier::all();
        return Inertia::render('Products/Edit', [
            'product' => $product,
            'suppliers' => $suppliers
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku,' . $product->id,
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'supplier_id' => 'required|exists:suppliers,id',
        ]);

        $product->update($request->all());
        return redirect()->route('products.index');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index');
    }
}