<?php

namespace Database\Factories;

use App\Models\KolApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KolApplication>
 */
class KolApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'full_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone_number' => fake()->optional()->phoneNumber(),
            'country' => fake()->country(),
            'primary_platform' => fake()->randomElement(['TikTok', 'Instagram', 'YouTube', 'Facebook', 'Twitter', 'LinkedIn', 'Other']),
            'profile_links' => fake()->text(500),
            'content_description' => fake()->text(500),
            'audience_size' => fake()->randomElement(['1K-10K', '10K-50K', '50K-100K', '100K-500K', '500K+']),
            'why_interested' => fake()->text(500),
        ];
    }
}
