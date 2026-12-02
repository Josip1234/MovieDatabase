<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tvshow', function (Blueprint $table) {
            $table->id();
            $table->string("name");
            $table->smallInteger("year_of_first_episode",false,true);
            $table->smallInteger("year_of_last_episode",false,true);
            $table->tinyInteger("number_of_seasons",false,true);
            $table->integer("number_of_episodes",false,true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tvshow');
    }
};
