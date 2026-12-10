<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;

class Round16Controller extends Controller
{
    public function showRoundOf16Matches()
    {
        $matches = Game::where('stage', 'round_of_16')->get();
        return view('round16', compact('matches'));
    }
}
