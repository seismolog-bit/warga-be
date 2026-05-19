<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Indomie', 'icon' => 'fa-utensils'],
            ['name' => 'Minuman', 'icon' => 'fa-glass-whiskey'],
            ['name' => 'Cemilan', 'icon' => 'fa-cookie'],
            ['name' => 'Extra Topping', 'icon' => 'fa-plus-circle'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => Str::slug($category['name'])],
                ['name' => $category['name'], 'icon' => $category['icon']]
            );
        }
    }
}
