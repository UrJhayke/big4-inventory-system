<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create(['name' => 'Sample Laptop', 'sku' => 'LAP-001', 'quantity' => 5, 'price' => 25000]);
        Product::create(['name' => 'Mechanical Keyboard', 'sku' => 'KBD-002', 'quantity' => 15, 'price' => 1500]);
    }
}