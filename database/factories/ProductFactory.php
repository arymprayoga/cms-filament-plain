<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->words(3, true);

        return [
            'title' => $title,
            'slug' => str($title)->slug().'-'.fake()->randomNumber(3),
            'description' => fake()->paragraphs(2, true),
        ];
    }

    /**
     * Configure the factory.
     */
    public function configure(): static
    {
        return $this->afterMaking(function (Product $product) {
            // Attach random categories to the product
            $categoryIds = Category::inRandomOrder()
                ->limit(fake()->numberBetween(0, 3))
                ->pluck('id');

            if ($categoryIds->isNotEmpty()) {
                $product->categories()->attach($categoryIds);
            }
        });
    }
}
