<?php

namespace Database\Factories;

use App\Models\RoomType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RoomType>
 */
class RoomTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->bothify('Suite ??###'),
            'description' => fake()->sentence(),
            'capacity' => fake()->numberBetween(1, 5),
            'price_per_night_cents' => fake()->numberBetween(60, 200) * 100,
            'is_active' => true,
        ];
    }
}
