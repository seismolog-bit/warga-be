<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $indomie = Category::where('name', 'Indomie')->first();
        $minuman = Category::where('name', 'Minuman')->first();
        $cemilan = Category::where('name', 'Cemilan')->first();
        $topping = Category::where('name', 'Extra Topping')->first();

        $products = [
            // Indomie
            [
                'category_id' => $indomie->id,
                'name' => 'Indomie Goreng Original',
                'price' => 10000,
                'stock' => 100,
            ],
            [
                'category_id' => $indomie->id,
                'name' => 'Indomie Goreng Aceh',
                'price' => 12000,
                'stock' => 50,
            ],
            [
                'category_id' => $indomie->id,
                'name' => 'Indomie Soto Medan',
                'price' => 10000,
                'stock' => 100,
            ],
            // Minuman
            [
                'category_id' => $minuman->id,
                'name' => 'Es Teh Manis',
                'price' => 5000,
                'stock' => 200,
            ],
            [
                'category_id' => $minuman->id,
                'name' => 'Nutrisari Jeruk',
                'price' => 6000,
                'stock' => 150,
            ],
            [
                'category_id' => $minuman->id,
                'name' => 'Kopi Kapal Api',
                'price' => 5000,
                'stock' => 100,
            ],
            // Cemilan
            [
                'category_id' => $cemilan->id,
                'name' => 'Gorengan Tempe',
                'price' => 2000,
                'stock' => 50,
            ],
            [
                'category_id' => $cemilan->id,
                'name' => 'Gorengan Bakwan',
                'price' => 2000,
                'stock' => 50,
            ],
            // Topping
            [
                'category_id' => $topping->id,
                'name' => 'Telor Ceplok',
                'price' => 4000,
                'stock' => 100,
            ],
            [
                'category_id' => $topping->id,
                'name' => 'Sawi',
                'price' => 1000,
                'stock' => 100,
            ],
            [
                'category_id' => $topping->id,
                'name' => 'Kornet',
                'price' => 5000,
                'stock' => 30,
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['slug' => Str::slug($product['name'])],
                $product
            );
        }
    }
}
