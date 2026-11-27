<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Wireless Mouse',
                'price' => 599.00,
                'stock_quantity' => 25,
            ],
            [
                'name' => 'Mechanical Keyboard',
                'price' => 2499.00,
                'stock_quantity' => 15,
            ],
            [
                'name' => 'USB Flash Drive 64GB',
                'price' => 399.00,
                'stock_quantity' => 40,
            ],
            [
                'name' => 'Gaming Headset',
                'price' => 1599.00,
                'stock_quantity' => 12,
            ],
            [
                'name' => 'HD Webcam',
                'price' => 1899.00,
                'stock_quantity' => 10,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}