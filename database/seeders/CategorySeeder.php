<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'IT', 'color' => '#0d6efd'],
            ['name' => 'devOps', 'color' => '#198754'],
            ['name' => 'CyperSecurity', 'color' => '#ffc107'],
            ['name' => 'Programming', 'color' => '#dc3545'],
            ['name' => 'QA', 'color' => '#6f42c1'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}