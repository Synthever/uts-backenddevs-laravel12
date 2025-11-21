<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class UpdateProductImagesSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        
        foreach ($products as $product) {
            // Update image name to use product ID
            $product->update([
                'image' => $product->id . '.jpg'
            ]);
            
            echo "Updated product {$product->id}: {$product->name} -> {$product->image}\n";
        }
    }
}
