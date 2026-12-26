<?php

namespace Database\Seeders;

use App\Models\Category;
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
        ['Iced Coffee', 59, 50, 'Iced Coffee'], ['Iced Matcha', 59, 40, 'Matcha and Tea'], ['Iced Mocha', 59, 40, 'Iced Coffee'],
        ['Iced Caramel', 59, 35, 'Iced Coffee'], ['Iced Black Coffee', 59, 60, 'Iced Coffee'], ['Iced Biscoff', 59, 30, 'Iced Coffee'],
        ['Cinnamon Roll', 39, 25, 'Pastries'], ['Buko Pie', 39, 20, 'Pies'], ['Latte', 59, 45, 'Hot Coffee'], ['Cappuccino', 59, 45, 'Hot Coffee'],
    ];

    foreach ($products as [$name, $price, $stock, $category]) {
        Product::create([
            'name' => $name,
            'price' => $price,
            'stock' => $stock,
            'category_id' => Category::where('name', $category)->value('id'),
        ]);
    }
}
}
