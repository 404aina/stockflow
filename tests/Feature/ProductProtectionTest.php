<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductProtectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(
            User::factory()->create([
                'role' => 'admin',
            ])
        );
    }

    public function test_product_with_transaction_history_cannot_be_deleted(): void
    {
        // Create a product
        $product = Product::create([
            'name' => 'Nike Shoes',
            'sku' => 'NKTEST001',
            'category' => 'Running',
            'price' => 350,
            'quantity' => 0,
            'min_stock' => 5,
        ]);

        // Create a stock movement record
        $product->stockMovements()->create([
            'type' => 'IN',
            'quantity' => 10,
            'notes' => 'Test delivery',
        ]);

        // Attempt to delete the product
        $response = $this->delete(
            route('products.destroy', $product)
        );

        // Laravel should reject the deletion
        $response->assertSessionHasErrors('delete');

        // Product must still exist
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
        ]);

        // Transaction history must still exist
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'quantity' => 10,
        ]);
    }
}