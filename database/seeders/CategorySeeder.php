<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'category' => 'Electronics',
                'description' => 'Electronic devices and accessories.',
            ],
            [
                'category' => 'Clothing',
                'description' => 'Men, women and children clothing.',
            ],
            [
                'category' => 'Furniture',
                'description' => 'Home and office furniture.',
            ],
            [
                'category' => 'Books',
                'description' => 'Books and educational materials.',
            ],
            [
                'category' => 'Sports',
                'description' => 'Sports equipment and accessories.',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['category' => $category['category']],
                ['description' => $category['description']]
            );
        }
    }
}
