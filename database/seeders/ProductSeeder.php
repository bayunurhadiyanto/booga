<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Boxy Oversize T-Shirt',
                'price' => 650000,
                'category' => 'T-Shirt',
                'colors' => json_encode(['Black', 'White', 'Gray']),
                'sizes' => json_encode(['S', 'M', 'L', 'XL']),
                'image' => 'boxy-tshirt.jpg',
                'stock' => 100,
                'is_active' => true,
            ],
            [
                'name' => 'Boxy Zipper Jacket',
                'price' => 1850000,
                'category' => 'Jacket',
                'colors' => json_encode(['Black', 'Navy', 'Olive']),
                'sizes' => json_encode(['M', 'L', 'XL']),
                'image' => 'boxy-jacket.jpg',
                'stock' => 50,
                'is_active' => true,
            ],
            [
                'name' => 'Boxy Hoodie',
                'price' => 1250000,
                'category' => 'Hoodie',
                'colors' => json_encode(['Black', 'Gray', 'Beige']),
                'sizes' => json_encode(['S', 'M', 'L', 'XL', 'XXL']),
                'image' => 'boxy-hoodie.jpg',
                'stock' => 75,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            DB::table('products')->insert([
                'name' => $product['name'],
                'price' => $product['price'],
                'category' => $product['category'],
                'colors' => $product['colors'],
                'sizes' => $product['sizes'],
                'image' => $product['image'],
                'stock' => $product['stock'],
                'is_active' => $product['is_active'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        echo "Seeder berhasil! 3 produk boxy ditambahkan.\n";
    }
}