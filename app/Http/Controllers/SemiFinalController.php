<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;

class SemiFinalController extends Controller
{
    public function showSemiFinal()
    {
        $matches = Game::where('stage', 'semi_finals')->get();
        return view('semifinal', compact('matches'));
    }
}