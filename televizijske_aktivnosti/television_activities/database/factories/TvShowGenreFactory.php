<?php

namespace Database\Factories;

use App\Models\TvShowGenre;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TvShowGenre>
 */
class TvShowGenreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "tv_show"=>fake()->numberBetween(1,10),
            "genre"=>fake()->numberBetween(1,10),
        ];
    }
}
