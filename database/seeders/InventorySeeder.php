<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        // Sample inventory products
        $products = [

            // FOOTWEAR
            [
                'name' => 'Nike Air Zoom Pegasus',
                'sku' => 'FT001',
                'category' => 'Footwear',
                'price' => 499.00,
                'quantity' => 35,
                'min_stock' => 10,
            ],
            [
                'name' => 'Adidas Ultraboost',
                'sku' => 'FT002',
                'category' => 'Footwear',
                'price' => 699.00,
                'quantity' => 20,
                'min_stock' => 10,
            ],
            [
                'name' => 'Puma Running Shoes',
                'sku' => 'FT003',
                'category' => 'Footwear',
                'price' => 299.00,
                'quantity' => 5,
                'min_stock' => 10,
            ],
            [
                'name' => 'Under Armour Training Shoes',
                'sku' => 'FT004',
                'category' => 'Footwear',
                'price' => 359.00,
                'quantity' => 0,
                'min_stock' => 8,
            ],
            [
                'name' => 'New Balance 574',
                'sku' => 'FT005',
                'category' => 'Footwear',
                'price' => 429.00,
                'quantity' => 18,
                'min_stock' => 5,
            ],

            // APPAREL
            [
                'name' => 'Nike Dri-FIT Shirt',
                'sku' => 'AP001',
                'category' => 'Apparel',
                'price' => 129.00,
                'quantity' => 60,
                'min_stock' => 15,
            ],
            [
                'name' => 'Adidas Training Shorts',
                'sku' => 'AP002',
                'category' => 'Apparel',
                'price' => 99.00,
                'quantity' => 45,
                'min_stock' => 10,
            ],
            [
                'name' => 'Puma Sports Jacket',
                'sku' => 'AP003',
                'category' => 'Apparel',
                'price' => 249.00,
                'quantity' => 8,
                'min_stock' => 10,
            ],
            [
                'name' => 'Running Compression Pants',
                'sku' => 'AP004',
                'category' => 'Apparel',
                'price' => 159.00,
                'quantity' => 25,
                'min_stock' => 8,
            ],
            [
                'name' => 'Sports Hoodie',
                'sku' => 'AP005',
                'category' => 'Apparel',
                'price' => 199.00,
                'quantity' => 30,
                'min_stock' => 10,
            ],

            // EQUIPMENT
            [
                'name' => 'Adidas Match Football',
                'sku' => 'EQ001',
                'category' => 'Equipment',
                'price' => 149.00,
                'quantity' => 40,
                'min_stock' => 10,
            ],
            [
                'name' => 'Wilson Basketball',
                'sku' => 'EQ002',
                'category' => 'Equipment',
                'price' => 179.00,
                'quantity' => 22,
                'min_stock' => 8,
            ],
            [
                'name' => 'Yonex Badminton Racket',
                'sku' => 'EQ003',
                'category' => 'Equipment',
                'price' => 389.00,
                'quantity' => 4,
                'min_stock' => 5,
            ],
            [
                'name' => 'Tennis Racket',
                'sku' => 'EQ004',
                'category' => 'Equipment',
                'price' => 329.00,
                'quantity' => 0,
                'min_stock' => 5,
            ],
            [
                'name' => 'Volleyball',
                'sku' => 'EQ005',
                'category' => 'Equipment',
                'price' => 89.00,
                'quantity' => 19,
                'min_stock' => 5,
            ],

            // ACCESSORIES
            [
                'name' => 'Sports Water Bottle',
                'sku' => 'AC001',
                'category' => 'Accessories',
                'price' => 39.00,
                'quantity' => 100,
                'min_stock' => 20,
            ],
            [
                'name' => 'Training Gloves',
                'sku' => 'AC002',
                'category' => 'Accessories',
                'price' => 59.00,
                'quantity' => 7,
                'min_stock' => 10,
            ],
            [
                'name' => 'Sports Backpack',
                'sku' => 'AC003',
                'category' => 'Accessories',
                'price' => 189.00,
                'quantity' => 28,
                'min_stock' => 10,
            ],
            [
                'name' => 'Running Cap',
                'sku' => 'AC004',
                'category' => 'Accessories',
                'price' => 69.00,
                'quantity' => 35,
                'min_stock' => 10,
            ],
            [
                'name' => 'Sports Socks',
                'sku' => 'AC005',
                'category' => 'Accessories',
                'price' => 29.00,
                'quantity' => 120,
                'min_stock' => 25,
            ],

            // FITNESS
            [
                'name' => 'Dumbbell 10kg',
                'sku' => 'FI001',
                'category' => 'Fitness',
                'price' => 119.00,
                'quantity' => 25,
                'min_stock' => 5,
            ],
            [
                'name' => 'Yoga Mat',
                'sku' => 'FI002',
                'category' => 'Fitness',
                'price' => 79.00,
                'quantity' => 32,
                'min_stock' => 10,
            ],
            [
                'name' => 'Resistance Band Set',
                'sku' => 'FI003',
                'category' => 'Fitness',
                'price' => 49.00,
                'quantity' => 6,
                'min_stock' => 10,
            ],
            [
                'name' => 'Skipping Rope',
                'sku' => 'FI004',
                'category' => 'Fitness',
                'price' => 35.00,
                'quantity' => 0,
                'min_stock' => 10,
            ],
            [
                'name' => 'Kettlebell 12kg',
                'sku' => 'FI005',
                'category' => 'Fitness',
                'price' => 149.00,
                'quantity' => 16,
                'min_stock' => 5,
            ],

        ];

        DB::transaction(function () use ($products) {

            $movements = [];

            foreach ($products as $index => $data) {

                // Skip existing products to prevent duplicates
                if (Product::where('sku', $data['sku'])->exists()) {
                    continue;
                }

                // Calculate sample transaction quantities
                $finalQuantity = $data['quantity'];

                $firstSale = 5 + ($index % 11);

                $secondSale = 3 + ($index % 8);

                $initialQuantity = $finalQuantity
                    + $firstSale
                    + $secondSale;

                // Create the product
                $product = new Product();

                $product->name = $data['name'];
                $product->sku = $data['sku'];
                $product->category = $data['category'];
                $product->price = $data['price'];
                $product->quantity = $finalQuantity;
                $product->min_stock = $data['min_stock'];

                $deliveryDate = now()
                    ->subDays(40 - ($index % 10))
                    ->subMinutes($index);

                $firstSaleDate = now()
                    ->subDays(25 - ($index % 10))
                    ->subMinutes($index);

                $secondSaleDate = now()
                    ->subDays(10 - ($index % 10))
                    ->subMinutes($index);

                $product->created_at = $deliveryDate;
                $product->updated_at = $secondSaleDate;

                $product->save();

                // Initial stock delivery
                $movements[] = [
                    'product_id' => $product->id,
                    'type' => 'IN',
                    'quantity' => $initialQuantity,
                    'notes' => 'Initial supplier delivery',
                    'request_id' => (string) Str::uuid(),
                    'created_at' => $deliveryDate,
                    'updated_at' => $deliveryDate,
                ];

                // First customer purchase
                $movements[] = [
                    'product_id' => $product->id,
                    'type' => 'OUT',
                    'quantity' => $firstSale,
                    'notes' => 'Retail customer purchase',
                    'request_id' => (string) Str::uuid(),
                    'created_at' => $firstSaleDate,
                    'updated_at' => $firstSaleDate,
                ];

                // Second customer purchase
                $movements[] = [
                    'product_id' => $product->id,
                    'type' => 'OUT',
                    'quantity' => $secondSale,
                    'notes' => 'Online customer order',
                    'request_id' => (string) Str::uuid(),
                    'created_at' => $secondSaleDate,
                    'updated_at' => $secondSaleDate,
                ];

            }

            // Arrange sample transactions by date
            usort($movements, function ($a, $b) {
                return $a['created_at']->getTimestamp()
                    <=> $b['created_at']->getTimestamp();
            });

            // Save all generated stock movements
            if (!empty($movements)) {
                StockMovement::insert($movements);
            }

        });
    }
}