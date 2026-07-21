<?php

namespace Database\Factories;

use App\Models\BusinessApplication;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BusinessApplication>
 */
class BusinessApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_name' => fake()->company(),
            'business_type' => fake()->randomElement(['Distributor', 'Retailer', 'Wholesaler', 'E-commerce', 'Other']),
            'contact_person' => fake()->name(),
            'business_email' => fake()->unique()->safeEmail(),
            'country' => fake()->country(),
            'sales_channel' => fake()->randomElement(['Online', 'Offline', 'Both']),
            'company_website' => fake()->optional()->url(),
            'brands_carried' => fake()->text(500),
        ];
    }
}
