<?php

namespace Database\Factories;

use App\Models\TvShow;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TvShow>
 */
class TvShowFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'=>fake()->randomElement([fake()->realText(30),fake()->text(30),fake()->colorName()]),
            'year_of_first_episode'=>fake()->numberBetween(0,2026),
            'year_of_last_episode'=>fake()->numberBetween(0,2026),
            'number_of_seasons'=>fake()->numberBetween(1,100),
            'number_of_episodes'=>fake()->numberBetween(1,22200)
        ];
    }
}
