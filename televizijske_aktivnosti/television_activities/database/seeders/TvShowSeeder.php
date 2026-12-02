<?php

namespace Database\Seeders;

use App\Models\TvShow;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TvShowSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TvShow::factory(10)->create();
    }
}
