<?php

namespace App\Http\Controllers;

use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Retrieve all products
        $products = Product::all();

        // 2. Count registered products
        $totalProducts = $products->count();

        // 3. Calculate total units in stock
        $totalStock = $products->sum('quantity');

        // 4. Calculate potential sales value of stock
        $inventoryValue = $products->sum(function ($product) {
            return $product->price * $product->quantity;
        });

        // 5. Find products that are out of stock
        $outOfStock = $products->filter(function ($product) {
            return $product->quantity == 0;
        });

        // 6. Find products that are running low
        $lowStock = $products->filter(function ($product) {
            return $product->quantity > 0 &&
                   $product->quantity <= $product->min_stock;
        });

        // 7. Count products requiring attention
        $lowStockAlerts = $lowStock->count() + $outOfStock->count();

        // 8. Group available stock by category
        $categoryStock = $products
            ->groupBy('category')
            ->map(function ($items) {
                return $items->sum('quantity');
            });

        // 9. Calculate products with healthy stock levels
        $healthyProducts = $totalProducts - $lowStockAlerts;

        // 10. Send the results to our dashboard page
        return view('dashboard.index', compact(
            'totalProducts',
            'totalStock',
            'inventoryValue',
            'outOfStock',
            'lowStock',
            'lowStockAlerts',
            'categoryStock',
            'healthyProducts'
        ));
    }
}