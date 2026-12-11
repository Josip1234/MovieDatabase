<?php

namespace Database\Seeders;

use App\Models\TvShow;
use App\Models\TvShowGenre;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TvShowGenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TvShowGenre::factory(10)->create();
    }
}
