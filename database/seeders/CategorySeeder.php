<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Web Development',
                'slug' => Str::slug('Web Development'),
                'image' => null,
                'icon' => 'fas fa-code',
                'status' => true,
                'description' => 'Learn how to build websites and web apps.',
            ],
            [
                'name' => 'Graphic Design',
                'slug' => Str::slug('Graphic Design'),
                'image' => null,
                'icon' => 'fas fa-paint-brush',
                'status' => true,
                'description' => 'Master design principles and tools.',
            ],
            [
                'name' => 'Data Science',
                'slug' => Str::slug('Data Science'),
                'image' => null,
                'icon' => 'fas fa-chart-line',
                'status' => true,
                'description' => 'Analyze and visualize data effectively.',
            ],
            [
                'name' => 'Digital Marketing',
                'slug' => Str::slug('Digital Marketing'),
                'image' => null,
                'icon' => 'fas fa-bullhorn',
                'status' => true,
                'description' => 'Promote products and services online.',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
