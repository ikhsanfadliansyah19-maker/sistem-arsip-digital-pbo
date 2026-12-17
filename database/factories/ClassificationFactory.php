<?php

namespace Database\Factories;

use App\Models\Classification;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Classification>
 */
class ClassificationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'KLS-'.fake()->unique()->numerify('###'),
            'name' => ucwords(fake()->words(2, true)),
            'description' => fake()->sentence(),
            'retention_years' => fake()->numberBetween(3, 15),
            'default_access' => fake()->randomElement(['public', 'confidential']),
        ];
    }
}
