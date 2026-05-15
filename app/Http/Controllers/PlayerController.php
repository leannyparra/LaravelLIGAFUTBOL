<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Player;
class PlayerController extends Controller
{
    public function pruebas()
    {
        $player = Player::find(1);

        return [
            'player' => $player,
            'team' => $player->team, 
            'goals' => $player->goals  
        ];
    }
}
