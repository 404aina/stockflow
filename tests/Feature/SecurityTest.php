<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect(route('login'));
    }

    public function test_guest_cannot_access_products(): void
    {
        $response = $this->get('/products');

        $response->assertRedirect(route('login'));
    }

    public function test_guest_cannot_create_product(): void
    {
        $response = $this->post(route('products.store'), [
            'name' => 'Unauthorized Product',
            'sku' => 'HACK001',
            'category' => 'Testing',
            'price' => 100,
            'min_stock' => 5,
        ]);

        $response->assertRedirect(route('login'));

        $this->assertDatabaseMissing('products', [
            'sku' => 'HACK001',
        ]);
    }

    public function test_guest_cannot_modify_stock(): void
    {
        $product = Product::create([
            'name' => 'Test Shoes',
            'sku' => 'SEC001',
            'category' => 'Footwear',
            'price' => 100,
            'quantity' => 20,
            'min_stock' => 5,
        ]);

        $response = $this->post(route('stock.store'), [
            'product_id' => $product->id,
            'type' => 'OUT',
            'quantity' => 10,
            'request_id' => (string) \Illuminate\Support\Str::uuid(),
        ]);

        $response->assertRedirect(route('login'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'quantity' => 20,
        ]);

        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_guest_cannot_delete_product(): void
    {
        $product = Product::create([
            'name' => 'Protected Product',
            'sku' => 'SEC002',
            'category' => 'Testing',
            'price' => 50,
            'quantity' => 0,
            'min_stock' => 5,
        ]);

        $response = $this->delete(
            route('products.destroy', $product)
        );

        $response->assertRedirect(route('login'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
        ]);
    }
}