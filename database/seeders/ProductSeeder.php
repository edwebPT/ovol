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
        Product::insert([
            [
                'name' => 'iPhone 15',
                'description' => 'Apple smartphone',
                'price' => 1000,
                'stock' => 10,
                'sku' => 'IPHONE-15',
                'available' => true,
            ],
            [
                'name' => 'Samsung S24',
                'description' => 'Samsung smartphone',
                'price' => 900,
                'stock' => 15,
                'sku' => 'SAMSUNG-S24',
                'available' => true,
            ],
            [
                'name' => 'iPhone 17',
                'description' => 'Apple smartphone',
                'price' => 1000,
                'stock' => 12,
                'sku' => 'IPHONE-17',
                'available' => true,
            ],
            [
                'name' => 'Samsung A5',
                'description' => 'Samsung smartphone',
                'price' => 900,
                'stock' => 3,
                'sku' => 'SAMSUNG-A5',
                'available' => true,
            ],
        ]);
    }
}
