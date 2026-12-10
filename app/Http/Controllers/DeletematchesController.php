<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game; // Assurez-vous d'importer le modèle Game


class DeletematchesController extends Controller
{
    
    public function index()
    {
        $matches = Game::all();
        return view('deletematches', compact('matches'));
    }

    public function delete(Request $request)
    {
        $team1 = $request->input('team1');
        $team2 = $request->input('team2');

        // Assuming the team names are unique and match only one record
        $match = Game::where('team1', $team1)->where('team2', $team2)->first();

        if (!$match) {
            return redirect()->back()->with('error', 'Match non trouvé.');
        }

        $match->delete();

        return redirect()->back()->with('success', 'Match supprimé avec succès.');
    }

}