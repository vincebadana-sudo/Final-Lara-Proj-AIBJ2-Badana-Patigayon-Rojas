<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['Iced Coffee', 'Cold coffee drinks served with ice.'],
            ['Hot Coffee', 'Freshly brewed hot coffee drinks.'],
            ['Matcha and Tea', 'Matcha and tea drinks.'],
            ['Smoothies', 'Blended fruit drinks.'],
            ['Pastries', 'Rolls and other baked treats.'],
            ['Pies', 'Local pies such as buko pie.'],
            ['Cakes', 'Whole cakes and slices.'],
            ['Cookies', 'Cookies baked in the cafe.'],
            ['Breads', 'Fresh breads for any time of the day.'],
            ['Sandwiches', 'Light meals to go with your drink.'],
        ];

        foreach ($categories as [$name, $description]) {
            Category::create(['name' => $name, 'description' => $description]);
        }
    }
}
