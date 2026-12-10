<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;

class QuartsfinaleController extends Controller
{
    public function showQuartsfinale()
    {
        $matches = Game::where('stage', 'quarter_finals')->get();
        return view('quartsfinale', compact('matches'));
    }
}
