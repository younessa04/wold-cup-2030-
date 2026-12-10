<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;

class Reserve3Controller extends Controller
{
    public function index()
    {
        $matches = [];
        foreach (range('A', 'L') as $group) {
            $matches[$group] = Game::where('groupe', $group)->get();
        }
        return view('reserve3', compact('matches'));
    }
}