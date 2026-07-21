<?php

namespace Database\Factories;

use App\Models\PartnerNews;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PartnerNews>
 */
class PartnerNewsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(rand(3, 6));
        $status = fake()->randomElement(['draft', 'published']);

        return [
            'company_name' => fake()->company(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->randomNumber(5),
            'content' => fake()->paragraphs(rand(2, 5), true),
            'status' => $status,
            'published_at' => $status === 'published' ? now() : null,
            'user_id' => User::inRandomOrder()->first()?->id,
        ];
    }
}
