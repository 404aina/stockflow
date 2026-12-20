<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockMovementController extends Controller
{
    // Display transaction history
    public function index(Request $request)
    {
        // Check the selected transaction filter
        $type = $request->query('type', 'ALL');

        // Only allow recognized filter values
        if (!in_array($type, ['ALL', 'IN', 'OUT'], true)) {
            $type = 'ALL';
        }

        // Start by preparing the transaction records
        $query = \App\Models\StockMovement::with('product');

        // Filter if the user selected Stock In or Stock Out
        if ($type !== 'ALL') {
            $query->where('type', $type);
        }

        // Retrieve the newest transactions first
        $movements = $query->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Send the records to our webpage
        return view('stock.history', compact('movements', 'type'));
    }
    // Show the Stock In / Stock Out form
    public function create()
    {
        $products = Product::orderBy('name')->get();

        // Generate a unique ID for this form
        $requestId = (string) \Illuminate\Support\Str::uuid();

        return view('stock.create', compact('products', 'requestId'));
    }

    // Process the stock movement
    public function store(Request $request)
    {
        // Step 1: Validate the submitted information
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:IN,OUT',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:1000',
            'request_id' => 'required|uuid',
        ]);

        // Step 2: Process everything inside one database transaction
        $processed = DB::transaction(function () use ($data) {

            // Step 3: Find and lock the selected product
            $product = Product::where('id', $data['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Step 4: Check whether this request was already processed
            $existingMovement = \App\Models\StockMovement::where(
                'request_id',
                $data['request_id']
            )->first();

            if ($existingMovement) {
                return false;
            }

            $quantity = (int) $data['quantity'];

            // Step 5: Calculate the new stock quantity
            if ($data['type'] === 'IN') {

                $newQuantity = $product->quantity + $quantity;

                if ($newQuantity > 4294967295) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'quantity' => 'Stock quantity is too large.',
                    ]);
                }

            } else {

                if ($product->quantity < $quantity) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'quantity' => 'Not enough stock available.',
                    ]);
                }

                $newQuantity = $product->quantity - $quantity;
            }

            // Step 6: Save the stock movement using its unique request ID
            $movement = \App\Models\StockMovement::firstOrCreate(
                ['request_id' => $data['request_id']],
                [
                    'product_id' => $product->id,
                    'type' => $data['type'],
                    'quantity' => $quantity,
                    'notes' => $data['notes'] ?? null,
                ]
            );

            // Another request may have created this movement first
            if (! $movement->wasRecentlyCreated) {
                return false;
            }

            // Step 7: Update the product quantity
            $product->quantity = $newQuantity;
            $product->save();

            return true;
        });

        // Step 8: Handle duplicate requests
        if (! $processed) {
            return redirect()->route('products.index')
                ->with('success', 'This stock movement was already processed.');
        }

        // Step 9: Handle successful transactions
        return redirect()->route('products.index')
            ->with('success', 'Stock updated successfully!');
    }
}