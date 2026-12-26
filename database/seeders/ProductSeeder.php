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
        ['Iced Coffee', 59, 50], ['Iced Matcha', 59, 40], ['Iced Mocha', 59, 40],
        ['Iced Caramel', 59, 35], ['Iced Black Coffee', 59, 60], ['Iced Biscoff', 59, 30],
        ['Cinnamon Roll', 39, 25], ['Buko Pie', 39, 20], ['Latte', 59, 45], ['Cappuccino', 59, 45],
    ];

    foreach ($products as [$name, $price, $stock]) {
        Product::create(['name' => $name, 'price' => $price, 'stock' => $stock]);
    }
}
}
