<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Food',
            'Travel',
            'Shopping',
            'Health',
            'Rent'
        ];

        foreach ($categories as $category) {

            Category::create([
                'name' => $category
            ]);

        }
    }
}