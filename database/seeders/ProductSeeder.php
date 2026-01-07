<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::factory()->createMany([
            ['name' => 'T-Shirt', 'price_cents' => 2500, 'stock_quantity' => 20],
            ['name' => 'Mug',     'price_cents' => 1500, 'stock_quantity' => 50],
            ['name' => 'Cap',     'price_cents' => 1800, 'stock_quantity' => 15],
        ]);
    }
}
