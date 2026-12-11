<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class TvShow extends Model
{
    use HasFactory, Notifiable;
    protected $table="tvshow";
    protected $fillable = [
        'name',
        'year_of_first_episode',
        'year_of_last_episode',
        'number_of_seasons',
        'number_of_episodes'
    ];
    public function tv_shows_genres(){
        return $this->hasMany(TvShowGenre::class,'tv_show','id');
    }
}
