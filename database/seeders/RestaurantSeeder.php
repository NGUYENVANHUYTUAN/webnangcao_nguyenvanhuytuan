<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RestaurantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create();
        
        // Tạo categories mẫu
        $cats = [
            \App\Models\Category::create(['name' => 'Bánh mì']),
            \App\Models\Category::create(['name' => 'Cơm Dĩa']),
            \App\Models\Category::create(['name' => 'Bún phở']),
        ];

        for ($i = 1; $i <= 10; $i++) {
            $cat = $cats[array_rand($cats)];
            \App\Models\Restaurant::create([
                'name' => 'Món ăn ' . $i,
                'description' => $faker->sentence(10),
                'price' => $faker->numberBetween(30, 100) * 1000,
                'image' => 'product-img-' . $i . '.jpg',
                'category_id' => $cat->id
            ]);
        }
    }
}
