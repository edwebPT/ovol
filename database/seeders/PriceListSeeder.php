<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PriceListSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('price_lists')->insert([
            [
                'name' => 'STANDARD',
            ],
            [
                'name' => 'GOLD',
            ],
        ]);
    }
}
