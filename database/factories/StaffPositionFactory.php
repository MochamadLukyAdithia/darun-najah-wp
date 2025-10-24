<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\StaffPosition;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StaffPosition>
 */
class StaffPositionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->jobTitle(),
        ];
    }
}
