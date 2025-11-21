<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $images = [];

        $products = [];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
