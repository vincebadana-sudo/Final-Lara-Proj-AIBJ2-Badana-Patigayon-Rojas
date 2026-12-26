<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Sale;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $statuses = ['completed', 'completed', 'completed', 'pending', 'cancelled'];

        foreach (range(1, 12) as $i) {
            $product = $products->random();
            $quantity = rand(1, 4);

            Sale::create([
                'product_id' => $product->id,
                'quantity' => $quantity,
                'total' => $product->price * $quantity,
                'sale_date' => now()->subDays(rand(0, 14))->toDateString(),
                'customer_name' => $i % 3 === 0 ? 'Walk-in customer ' . $i : null,
                'status' => $statuses[array_rand($statuses)],
            ]);
        }
    }
}