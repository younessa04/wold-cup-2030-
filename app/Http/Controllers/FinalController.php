<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;

class FinalController extends Controller
{
    public function showFinal()
    {
        $matches = Game::where('stage', 'final_stage')->get();
        return view('final', compact('matches'));
    }
}
