<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administator',
            'email' => 'admin@test.com',
            'role' => 'admin',
            'password' => Hash::make('password'),
            'price_list_id' => 1, // ADMIN
        ]);
        User::create([
            'name' => 'Standard Client',
            'email' => 'standard@test.com',
            'password' => Hash::make('password'),
            'price_list_id' => 1, // STANDARD
        ]);

        User::create([
            'name' => 'Gold Client',
            'email' => 'gold@test.com',
            'password' => Hash::make('password'),
            'price_list_id' => 2, // GOLD
        ]);
    }
}
