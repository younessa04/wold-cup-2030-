<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game; // Assurez-vous d'importer le modèle Game


class UpdatematchesController extends Controller
{
    
    public function index()
    {
        $matches = Game::all();
        return view('updatematches', compact('matches'));
    }

}