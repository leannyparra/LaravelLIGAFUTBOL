<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'date', 
        'local_goals', 
        'away_goals'
    ];

    public function teams()
    {
        return $this->belongsToMany('App\Models\Team', 'team_game');
    }
    public function goals()
    {
        return $this->hasMany('App\Models\Goal');
    }
}
