<?php

namespace Database\Factories;

use App\Models\SocialMedia;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SocialMedia>
 */
class SocialMediaFactory extends Factory
{
    protected $model = SocialMedia::class;

    public function definition(): array
    {
        return [
            'tiktok_url' => fake()->optional()->url(),
            'facebook_url' => fake()->optional()->url(),
            'linkedin_url' => fake()->optional()->url(),
            'instagram_url' => fake()->optional()->url(),
        ];
    }
}
