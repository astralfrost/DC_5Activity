<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Http\Request;
use Inertia\Inertia;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::with('product')->latest()->get();
        return Inertia::render('Inventories/Index', ['inventories' => $inventories]);
    }

    public function edit(Inventory $inventory)
    {
        $inventory->load('product');
        return Inertia::render('Inventories/Edit', ['inventory' => $inventory]);
    }

    public function update(Request $request, Inventory $inventory)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'maximum_stock' => 'required|integer|min:0',
            'location' => 'required|string|max:255',
        ]);

        $inventory->update($request->all());
        return redirect()->route('inventories.index');
    }
}