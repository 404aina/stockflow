<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Demo users can view inventory information.
     */
    public function test_demo_user_can_view_inventory(): void
    {
        $demo = User::factory()->create([
            'role' => 'demo',
        ]);

        $this->actingAs($demo);

        $this->get(route('dashboard'))
            ->assertOk();

        $this->get(route('products.index'))
            ->assertOk();

        $this->get(route('stock.history'))
            ->assertOk();
    }

    /**
     * Demo users cannot access product management pages.
     */
    public function test_demo_user_cannot_access_product_management(): void
    {
        $demo = User::factory()->create([
            'role' => 'demo',
        ]);

        $product = Product::create([
            'name' => 'Test Product',
            'sku' => 'TEST-001',
            'category' => 'Testing',
            'price' => 50,
            'quantity' => 0,
            'min_stock' => 5,
        ]);

        $this->actingAs($demo);

        // Cannot open Add Product page
        $this->get(route('products.create'))
            ->assertForbidden();

        // Cannot create a product
        $this->post(route('products.store'), [])
            ->assertForbidden();

        // Cannot open Edit Product page
        $this->get(route('products.edit', $product))
            ->assertForbidden();

        // Cannot update a product
        $this->put(route('products.update', $product), [])
            ->assertForbidden();

        // Cannot delete a product
        $this->delete(route('products.destroy', $product))
            ->assertForbidden();

        // Confirm the product still exists
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
        ]);
    }

    /**
     * Demo users cannot perform stock transactions.
     */
    public function test_demo_user_cannot_manage_stock(): void
    {
        $demo = User::factory()->create([
            'role' => 'demo',
        ]);

        $this->actingAs($demo);

        // Cannot open Stock In/Out page
        $this->get(route('stock.create'))
            ->assertForbidden();

        // Cannot submit Stock In/Out
        $this->post(route('stock.store'), [])
            ->assertForbidden();
    }

    /**
     * Administrators can access management pages.
     */
    public function test_admin_can_access_management_pages(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        $this->get(route('products.create'))
            ->assertOk();

        $this->get(route('stock.create'))
            ->assertOk();
    }
}
