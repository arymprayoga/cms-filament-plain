<?php

namespace Database\Factories;

use App\Models\Kol;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Kol>
 */
class KolFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $judul = fake()->words(3, true);

        return [
            'judul' => $judul,
            'slug' => Str::slug($judul).'-'.fake()->randomNumber(4),
            'video' => fake()->url(),
            'caption' => fake()->paragraph(),
            'featured' => false,
            'is_active' => true,
            'sort_order' => fake()->numberBetween(0, 100),
        ];
    }
}
