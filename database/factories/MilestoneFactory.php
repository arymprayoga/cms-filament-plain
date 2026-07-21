<?php

namespace Database\Factories;

use App\Models\Milestone;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Milestone>
 */
class MilestoneFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(3);

        return [
            'title' => $title,
            'slug' => str($title)->slug().'-'.fake()->randomNumber(3),
            'year' => fake()->numberBetween(2000, (int) date('Y')),
            'description' => fake()->paragraphs(2, true),
            'featured' => fake()->boolean(20), // 20% chance of being featured
        ];
    }
}
