<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['name' => 'Laptop', 'price' => 999.99, 'stock_quantity' => 15],
            ['name' => 'Mouse', 'price' => 25.99, 'stock_quantity' => 50],
            ['name' => 'Keyboard', 'price' => 75.99, 'stock_quantity' => 30],
            ['name' => 'Monitor', 'price' => 299.99, 'stock_quantity' => 3],
            ['name' => 'Headphones', 'price' => 149.99, 'stock_quantity' => 20],
            ['name' => 'Webcam', 'price' => 89.99, 'stock_quantity' => 5],
            ['name' => 'USB Cable', 'price' => 9.99, 'stock_quantity' => 100],
            ['name' => 'External SSD', 'price' => 199.99, 'stock_quantity' => 2],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
