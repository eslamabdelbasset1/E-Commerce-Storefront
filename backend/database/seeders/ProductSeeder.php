<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $electronicsId = Category::where('slug', 'electronics')->first()->id;
        $clothingId = Category::where('slug', 'clothing')->first()->id;
        $homeId = Category::where('slug', 'home-kitchen')->first()->id;

        $products = [
            [
                'name' => 'Wireless Headphones',
                'description' => 'High-quality wireless headphones with noise cancellation',
                'price' => 199.99,
                'image_url' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e',
                'inventory_count' => 25,
                'category_id' => $electronicsId,
            ],
            [
                'name' => 'Smart Watch',
                'description' => 'Feature-rich smartwatch with health monitoring',
                'price' => 249.99,
                'image_url' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30',
                'inventory_count' => 15,
                'category_id' => $electronicsId,
            ],
            [
                'name' => 'Running Shoes',
                'description' => 'Comfortable running shoes for all terrains',
                'price' => 89.99,
                'image_url' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff',
                'inventory_count' => 30,
                'category_id' => $clothingId,
            ],
            [
                'name' => 'Coffee Maker',
                'description' => 'Automatic coffee maker with programmable settings',
                'price' => 79.99,
                'image_url' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e',
                'inventory_count' => 20,
                'category_id' => $homeId,
            ],
            [
                'name' => 'Bluetooth Speaker',
                'description' => 'Portable Bluetooth speaker with excellent sound quality',
                'price' => 129.99,
                'image_url' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1',
                'inventory_count' => 18,
                'category_id' => $electronicsId,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('Products seeded successfully!');
    }
}
