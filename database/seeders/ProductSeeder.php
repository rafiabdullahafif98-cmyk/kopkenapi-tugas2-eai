<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Product::insert([
            [
                'name' => 'Kopi Kenangan Mantan',
                'category' => 'Coffee',
                'price_r' => 19000,
                'price_l' => 25000,
                'price_j' => 33000,
            ],
            [
                'name' => 'Americano',
                'category' => 'Coffee',
                'price_r' => 15000,
                'price_l' => 20000,
                'price_j' => 27000,
            ],
            [
                'name' => 'Avocado Choco',
                'category' => 'Chocolate & Sweets',
                'price_r' => 26000,
                'price_l' => 36000,
                'price_j' => 42000,
            ],
            [
                'name' => 'Earl Grey Tea',
                'category' => 'Tea Blend',
                'price_r' => 15000,
                'price_l' => 19000,
                'price_j' => 26000,
            ],
        ]);
    }
}
