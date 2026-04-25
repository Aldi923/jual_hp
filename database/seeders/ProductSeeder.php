<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Facades\Http;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $response = Http::get('https://dummyjson.com/products/category/smartphones');
        
        if ($response->successful()) {
            $products = $response->json('products');
            
            foreach ($products as $product) {
                $ramOptions = [4, 6, 8, 12, 16];
                $storageOptions = [64, 128, 256, 512];
                $cameraOptions = ['50MP + 12MP', '108MP + 12MP', '64MP + 8MP', '48MP + 12MP', '200MP + 50MP'];

                Product::create([
                    'id' => $product['id'],
                    'name' => $product['title'],
                    'brand' => $product['brand'] ?? 'Unknown',
                    'price' => $product['price'] * 15000,
                    'ram' => $ramOptions[array_rand($ramOptions)],
                    'storage' => $storageOptions[array_rand($storageOptions)],
                    'camera' => $cameraOptions[array_rand($cameraOptions)],
                    'rating' => $product['rating'] ?? 0,
                    'reviews' => json_encode($product['reviews'] ?? []),
                    'description' => $product['description'],
                    'stock' => $product['stock'],
                    'image' => $product['thumbnail']
                ]);
            }
        }
    }
}
