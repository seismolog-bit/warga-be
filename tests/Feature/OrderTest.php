<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Table;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_place_an_order()
    {
        $this->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);
        $table = Table::create(['name' => 'Meja 01', 'capacity' => 2]);
        $category = Category::create(['name' => 'Makanan', 'slug' => 'makanan']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Nasi Goreng',
            'slug' => 'nasi-goreng',
            'price' => 15000,
            'stock' => 10
        ]);

        $response = $this->postJson(route('customer.checkout'), [
            'table_id' => $table->id,
            'customer_name' => 'Budi',
            'items' => [
                ['product_id' => $product->id, 'qty' => 2, 'price' => 15000]
            ]
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('orders', ['grand_total' => 30000]);
    }
}
