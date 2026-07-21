<?php

namespace Database\Factories;

use App\Models\EmailSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmailSetting>
 */
class EmailSettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'subject' => fake()->sentence(),
            'body' => fake()->paragraphs(3, true),
            'cc' => fake()->optional()->email(),
            'is_active' => true,
            'sort_order' => 0,
            'type' => 'general',
        ];
    }
}
