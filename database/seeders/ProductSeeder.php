<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Kemeja', 'price' => 275000, 'stock' => 12, 'category' => 'Pakaian'],
            ['name' => 'Topi', 'price' => 75000, 'stock' => 20, 'category' => 'Aksesoris'],
            ['name' => 'Tas Ransel', 'price' => 175000, 'stock' => 15, 'category' => 'Tas'],
            ['name' => 'Tas Ransel Urban', 'price' => 195000, 'stock' => 10, 'category' => 'Tas'],
            ['name' => 'Tas Selempang', 'price' => 150000, 'stock' => 8, 'category' => 'Tas'],
            ['name' => 'Tas Laptop', 'price' => 225000, 'stock' => 9, 'category' => 'Tas'],
            ['name' => 'Tumbler', 'price' => 75000, 'stock' => 25, 'category' => 'Aksesoris'],
            ['name' => 'Kursi', 'price' => 375000, 'stock' => 5, 'category' => 'Perabotan'],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['name' => $product['name']],
                $product + ['shop' => 'BagStudio', 'description' => 'Produk berkualitas dari BagStudio.']
            );
        }
    }
}
