<?php

namespace Database\Factories;

use App\Models\HowToGuide;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<HowToGuide>
 */
class HowToGuideFactory extends Factory
{
    protected $model = HowToGuide::class;

    public function definition(): array
    {
        $title = fake()->sentence(rand(3, 6));
        $status = fake()->randomElement(['draft', 'published']);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->randomNumber(5),
            'content' => fake()->paragraphs(rand(2, 5), true),
            'status' => $status,
            'published_at' => $status === 'published' ? now() : null,
            'user_id' => User::inRandomOrder()->first()?->id,
        ];
    }
}
