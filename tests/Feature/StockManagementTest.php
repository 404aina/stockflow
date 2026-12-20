<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockManagementTest extends TestCase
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

    public function test_cannot_remove_more_stock_than_available(): void
    {
        // Step 1: Create a sample product
        $product = Product::create([
            'name' => 'Test Shoes',
            'sku' => 'TEST001',
            'category' => 'Footwear',
            'price' => 100,
            'quantity' => 10,
            'min_stock' => 5,
        ]);

        // Step 2: Attempt to remove 20 units
        $response = $this->post(route('stock.store'), [
            'product_id' => $product->id,
            'type' => 'OUT',
            'quantity' => 20,
            'request_id' => (string) \Illuminate\Support\Str::uuid(),
        ]);

        // Step 3: Check that the request was rejected
        $response->assertSessionHasErrors('quantity');

        // Step 4: Confirm stock is still 10
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'quantity' => 10,
        ]);

        // Step 5: Confirm no transaction was saved
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_stock_in_updates_quantity_and_history(): void
    {
        // Create a product with 10 units
        $product = Product::create([
            'name' => 'Test Shoes',
            'sku' => 'TEST002',
            'category' => 'Footwear',
            'price' => 100,
            'quantity' => 10,
            'min_stock' => 5,
        ]);

        $requestId = (string) \Illuminate\Support\Str::uuid();

        // Simulate receiving 5 new units
        $response = $this->post(route('stock.store'), [
            'product_id' => $product->id,
            'type' => 'IN',
            'quantity' => 5,
            'notes' => 'Supplier delivery',
            'request_id' => $requestId,
        ]);

        // Check that Laravel redirects successfully
        $response->assertRedirect(route('products.index'));

        // Check the new stock quantity
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'quantity' => 15,
        ]);

        // Check transaction history
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'IN',
            'quantity' => 5,
            'notes' => 'Supplier delivery',
            'request_id' => $requestId,
        ]);
    }
    public function test_stock_out_updates_quantity_and_history(): void
    {
        // Create a product with 20 units
        $product = Product::create([
            'name' => 'Test Football',
            'sku' => 'TEST003',
            'category' => 'Sports',
            'price' => 80,
            'quantity' => 20,
            'min_stock' => 5,
        ]);

        $requestId = (string) \Illuminate\Support\Str::uuid();

        // Simulate removing 8 units
        $response = $this->post(route('stock.store'), [
            'product_id' => $product->id,
            'type' => 'OUT',
            'quantity' => 8,
            'notes' => 'Customer purchase',
            'request_id' => $requestId,
        ]);

        // Check successful redirect
        $response->assertRedirect(route('products.index'));

        // Verify remaining stock
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'quantity' => 12,
        ]);

        // Verify transaction history
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'OUT',
            'quantity' => 8,
            'notes' => 'Customer purchase',
            'request_id' => $requestId,
        ]);
    }
    public function test_invalid_stock_quantities_are_rejected(): void
    {
        // Create a sample product
        $product = Product::create([
            'name' => 'Test Bag',
            'sku' => 'TEST004',
            'category' => 'Accessories',
            'price' => 50,
            'quantity' => 10,
            'min_stock' => 5,
        ]);

        // Quantities that should not be accepted
        $invalidQuantities = [0, -5, 2.5, 'abc'];

        foreach ($invalidQuantities as $quantity) {

            // Try submitting an invalid quantity
            $response = $this->post(route('stock.store'), [
                'product_id' => $product->id,
                'type' => 'OUT',
                'quantity' => $quantity,
                'request_id' => (string) \Illuminate\Support\Str::uuid(),
            ]);

            // Laravel should reject the quantity
            $response->assertSessionHasErrors('quantity');
        }

        // Product quantity must remain unchanged
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'quantity' => 10,
        ]);

        // No transaction should be recorded
        $this->assertDatabaseCount('stock_movements', 0);
    }
    public function test_duplicate_stock_submission_is_not_processed_twice(): void
    {
        // Step 1: Create a product with 20 units
        $product = Product::create([
            'name' => 'Duplicate Test Shoes',
            'sku' => 'DUP001',
            'category' => 'Footwear',
            'price' => 100,
            'quantity' => 20,
            'min_stock' => 5,
        ]);

        // Step 2: Generate ONE request ID
        $requestId = (string) \Illuminate\Support\Str::uuid();

        // Step 3: Prepare the submission
        $data = [
            'product_id' => $product->id,
            'type' => 'IN',
            'quantity' => 10,
            'notes' => 'Supplier delivery',
            'request_id' => $requestId,
        ];

        // Step 4: Submit the request for the first time
        $firstResponse = $this->post(route('stock.store'), $data);

        $firstResponse->assertRedirect(route('products.index'));

        // Step 5: Submit exactly the same request again
        $secondResponse = $this->post(route('stock.store'), $data);

        $secondResponse->assertRedirect(route('products.index'));

        // Step 6: Stock should increase only once
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'quantity' => 30,
        ]);

        // Step 7: Only one transaction should exist
        $this->assertDatabaseCount('stock_movements', 1);

        // Step 8: Verify the request ID was recorded
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'request_id' => $requestId,
            'type' => 'IN',
            'quantity' => 10,
        ]);
    }
}