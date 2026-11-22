<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product; // Panggil Model Product

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Kita buat perulangan untuk mengisi 25 data dummy
        for ($i = 1; $i <= 25; $i++) {
            Product::create([
                'name_product'  => 'Produk Dummy ' . $i,
                'stock_product' => rand(10, 100),
                'price_product' => rand(10000, 50000),
                'desc_product'  => 'Ini adalah deskripsi untuk produk dummy ke-' . $i,
                'id_category'   => rand(1, 3), // Random id_category 1-3
            ]);
        }
    }
}