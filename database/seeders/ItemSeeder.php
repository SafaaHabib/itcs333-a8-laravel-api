<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        Item::insert([
            [
                'name' => 'Laptop',
                'price' => 450.00,
                'stock' => 10,
            ],
            [
                'name' => 'Mouse',
                'price' => 15.50,
                'stock' => 25,
            ],
            [
                'name' => 'Keyboard',
                'price' => 30.00,
                'stock' => 20,
            ],
            [
                'name' => 'Monitor',
                'price' => 180.00,
                'stock' => 8,
            ],
            [
                'name' => 'Headphones',
                'price' => 45.00,
                'stock' => 15,
            ],
        ]);
    }
}
