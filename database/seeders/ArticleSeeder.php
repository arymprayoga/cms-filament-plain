<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Article::factory(10)->create(['domain_slug' => 'global'])->each(function (Article $article, int $index) {
            if ($index < 2) {
                $article->update([
                    'subtitle' => 'This is a sample subtitle for article '.($index + 1),
                ]);
            }

            if ($index === 0) {
                $article->update(['featured' => true]);
            }
        });
    }
}
