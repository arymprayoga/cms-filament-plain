<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Technology', 'featured' => true],
            ['name' => 'Business', 'featured' => true],
            ['name' => 'Design', 'featured' => true],
            ['name' => 'Marketing', 'featured' => false],
            ['name' => 'Finance', 'featured' => false],
            ['name' => 'Health', 'featured' => true],
            ['name' => 'Education', 'featured' => false],
            ['name' => 'Entertainment', 'featured' => false],
            ['name' => 'Sports', 'featured' => false],
            ['name' => 'Travel', 'featured' => false],
        ];

        foreach ($categories as $category) {
            Category::factory()->create(array_merge($category, ['domain_slug' => 'global']));
        }
    }
}
