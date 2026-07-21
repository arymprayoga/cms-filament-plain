<?php

namespace Database\Factories;

use App\Models\HeroSlide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HeroSlide>
 */
class HeroSlideFactory extends Factory
{
    protected static ?int $counter = 0;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $buttonTexts = ['Learn More', 'Shop Now', 'Get Started', 'View Details', 'Discover', 'Explore'];

        return [
            'title' => fake()->catchPhrase(),
            'description' => fake()->boolean(70) ? fake()->optional()->sentence() : null,
            'link' => fake()->boolean(70) ? fake()->optional()->url() : null,
            'button_text' => fake()->randomElement($buttonTexts),
            'sort_order' => self::$counter++,
            'is_active' => fake()->boolean(80),
            'slug' => fake()->unique()->slug().'-'.fake()->randomNumber(3, true),
        ];
    }
}
