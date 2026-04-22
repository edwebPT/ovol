<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PriceListProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('price_list_product')->insert([
            [
                'price_list_id' => 2,
                'product_id' => 1,
                'price' => 900,
            ],
            [
                'price_list_id' => 2,
                'product_id' => 2,
                'price' => 800,
            ],
        ]);
    }
}
