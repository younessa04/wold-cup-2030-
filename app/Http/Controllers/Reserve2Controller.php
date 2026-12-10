<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game; 

class Reserve2Controller extends Controller
{
    public function index()
    {
        $matches = Game::all();
        $excludedMatches = session()->get('excludedMatches', []); // Assurez-vous que la variable $excludedMatches est initialisée
        return view('reserve2', compact('matches', 'excludedMatches'));
    }
}
