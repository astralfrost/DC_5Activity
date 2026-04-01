<?php

namespace Database\Seeders;

use App\Models\Supplier;
use App\Models\Product;
use App\Models\Inventory;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create 5 suppliers
        $suppliers = Supplier::factory()->count(5)->create();
        
        // Create 20 products with inventory
        Product::factory()
            ->count(20)
            ->recycle($suppliers)
            ->has(Inventory::factory())
            ->create();
    }
}