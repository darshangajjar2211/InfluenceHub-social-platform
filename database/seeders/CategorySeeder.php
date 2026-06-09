<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Fashion',
                'icon' => 'fa-solid fa-shirt',
                'bg_color' => 'bg-indigo-50',
                'text_color' => 'text-indigo-500',
            ],
            [
                'name' => 'Tech',
                'icon' => 'fa-solid fa-laptop',
                'bg_color' => 'bg-pink-50',
                'text_color' => 'text-pink-500',
            ],
            [
                'name' => 'Fitness',
                'icon' => 'fa-solid fa-dumbbell',
                'bg_color' => 'bg-emerald-50',
                'text_color' => 'text-emerald-500',
            ],
            [
                'name' => 'Gaming',
                'icon' => 'fa-solid fa-gamepad',
                'bg_color' => 'bg-purple-50',
                'text_color' => 'text-purple-500',
            ],
            [
                'name' => 'Food',
                'icon' => 'fa-solid fa-burger',
                'bg_color' => 'bg-orange-50',
                'text_color' => 'text-orange-500',
            ],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
