<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    $products = [
        ['Iced Coffee', 90, 50], ['Iced Matcha', 110, 40], ['Iced Mocha', 105, 40],
        ['Iced Caramel', 105, 35], ['Iced Black Coffee', 80, 60], ['Iced Biscoff', 120, 30],
        ['Cinnamon Roll', 75, 25], ['Buko Pie', 65, 20], ['Latte', 100, 45], ['Cappuccino', 95, 45],
    ];

    foreach ($products as [$name, $price, $stock]) {
        Product::create(['name' => $name, 'price' => $price, 'stock' => $stock]);
    }
}
}
