<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Huiles moteur', 'slug' => 'huiles-moteur', 'sort_order' => 10],
            ['name' => 'Filtres', 'slug' => 'filtres', 'sort_order' => 20],
            ['name' => 'Liquides', 'slug' => 'liquides', 'sort_order' => 30],
            ['name' => 'Additifs', 'slug' => 'additifs', 'sort_order' => 40],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category + ['is_active' => true]);
        }
    }
}
