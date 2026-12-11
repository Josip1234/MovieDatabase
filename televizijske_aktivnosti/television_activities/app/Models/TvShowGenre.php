<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class TvShowGenre extends Model
{
    use HasFactory, Notifiable;
    protected $table="tvshow_genre";
    protected $fillable = [
        "tv_show",
        "genre"
    ];
    protected $casts = [
        "tv_show"=>'integer',
        "genre"=>'integer'
    ];
    public function tv_shows(){
        return $this->belongsTo(TvShow::class,'tv_show','id');
    }
    public function genres(){
        return $this->belongsTo(VrstaFilma::class,'genre','id');
    }
}
