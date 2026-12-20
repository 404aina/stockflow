<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    // 1. Display products and handle search
    public function index(Request $request)
    {
        // Validate search input
        $data = $request->validate([
            'search' => 'nullable|string|max:100',
        ]);

        // Remove unnecessary spaces
        $search = trim($data['search'] ?? '');

        // Retrieve products
        $products = Product::query()

            // Apply search only when something is entered
            ->when($search !== '', function ($query) use ($search) {

                $query->where(function ($q) use ($search) {

                    // Search without worrying about uppercase or lowercase
                    $q->whereLike('name', "%{$search}%")
                    ->orWhereLike('sku', "%{$search}%")
                    ->orWhereLike('category', "%{$search}%");

                });

            })

            // Display newest products first
            ->orderByDesc('id')

            // Display 10 products per page
            ->paginate(10)

            // Keep search results when changing pages
            ->withQueryString();

        return view('products.index', compact('products', 'search'));
    }

    // 2. Display the Add Product form
    public function create()
    {
        return view('products.create');
    }

    // 3. Save a new product
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:255|unique:products,sku',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0|max:99999999.99|decimal:0,2',
            'min_stock' => 'required|integer|min:0|max:4294967295',
        ]);

        // New products start with no stock
        $data['quantity'] = 0;

        Product::create($data);

        return redirect()->route('products.index')
            ->with('success', 'Product added successfully!');
    }

    // 4. Display the Edit Product form
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // 5. Save changes to an existing product
    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',

            'sku' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'sku')->ignore($product),
            ],

            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0|max:99999999.99|decimal:0,2',
            'min_stock' => 'required|integer|min:0|max:4294967295',
        ]);

        $product->update($data);

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully!');
    }

    // 6. Delete an unused product safely
    public function destroy(Product $product)
    {
        // Don't delete products with transaction history
        if ($product->stockMovements()->exists()) {
            return back()->withErrors([
                'delete' => 'Cannot delete a product with stock history.',
            ]);
        }

        // Don't delete products that still have stock
        if ($product->quantity > 0) {
            return back()->withErrors([
                'delete' => 'Remove the remaining stock before deleting.',
            ]);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully!');
    }
}