<?php 
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;


class GameController extends Controller
{

    public function showMatches()
    {
        $matches = Game::all();
        return View::make('reserve1', compact('matches'));
    }
   public function chooseMatch(Request $request)
{
    // Récupérer les noms des équipes saisis par l'utilisateur
    $team1Name = $request->input('team1');
    $team2Name = $request->input('team2');

    // Rechercher le match correspondant aux noms des équipes
    $selectedMatch = Game::where('team1', 'like', '%' . $team1Name . '%')
                          ->where('team2', 'like', '%' . $team2Name . '%')
                          ->first();

    // Vérifier si un match correspondant a été trouvé
    if ($selectedMatch) {
        // Rediriger l'utilisateur vers la vue fupdatematches avec l'ID du match
        return view('fupdatematches', compact('selectedMatch'));
    } else {
        // Si aucun match correspondant n'a été trouvé, rediriger avec un message d'erreur
        return redirect()->back()->with('error', 'Aucun match correspondant trouvé.');
    }
}

 
    public function update(Request $request, $id)
    {
        // Valider les données du formulaire
        $validatedData = $request->validate([
            'team1' => 'required|string|max:255',
            'logo1' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'team2' => 'required|string|max:255',
            'logo2' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'date' => 'required|date',
            'stade' => 'required|string|max:255',
            'stage' => 'required|string|max:255',
            'groupe' => $request->input('stage') == 'group_stage' ? 'required|string|max:1' : 'nullable|string|max:1',
        ]);
    
        // Récupérer le match à modifier
        $game = Game::findOrFail($id);
    
        // Mettre à jour les données du match
        $game->team1 = $validatedData['team1'];
        $game->team2 = $validatedData['team2'];
        $game->date = $validatedData['date'];
        $game->stade = $validatedData['stade'];
        $game->stage = $validatedData['stage'];

         // Si le stage n'est pas 'group_stage', définir groupe comme nul
            if ($request->input('stage') != 'group_stage') {
                $game->groupe = null;
            } else {
                $game->groupe = $validatedData['groupe'];
            }

        // Gérer l'envoi et le stockage des logos
        if ($request->hasFile('logo1')) {
            $logo1Name = $request->file('logo1')->getClientOriginalName();
            $request->file('logo1')->move(public_path('images/logo'), $logo1Name);
            $game->logo1 = 'images/logo/' . $logo1Name;
        }
    
        if ($request->hasFile('logo2')) {
            $logo2Name = $request->file('logo2')->getClientOriginalName();
            $request->file('logo2')->move(public_path('images/logo'), $logo2Name);
            $game->logo2 = 'images/logo/' . $logo2Name;
        }
    
        // Sauvegarder les modifications
        if ($game->save()) {
            // Si le jeu est mis à jour avec succès, définissez un message de succès
            Session::flash('success', 'Match mis à jour avec succès.');
        } else {
            // Si une erreur survient lors de la mise à jour du jeu, définissez un message d'erreur
            Session::flash('error', 'Une erreur est survenue lors de la mise à jour du match.');
        }
    
        // Rediriger l'utilisateur vers une page de confirmation ou une autre page appropriée
        return redirect()->back();
    }
    

    public function store(Request $request)
    {
        $rules = [
            'team1' => 'required|string|max:255',
            'logo1' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'team2' => 'required|string|max:255',
            'logo2' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'date' => 'required|date',
            'stade' => 'required|string|max:255',
            'stage' => 'required|string|max:255',
            
        ];
    
        // Conditionally add the 'groupe' validation rule
        if ($request->input('stage') == 'group_stage') {
            $rules['groupe'] = 'required|string|max:1';
        }
    
        $validatedData = $request->validate($rules);
    
        // Enregistrer les données dans la base de données
        $game = new Game($validatedData);
        // Si le stage n'est pas 'group_stage', définir groupe comme nul
        if ($request->input('stage') != 'group_stage') {
            $game->groupe = null;
        }
        
        // Gérer l'envoi et le stockage des logos
        if ($request->hasFile('logo1')) {
            $logo1Name = $request->file('logo1')->getClientOriginalName();
            $request->file('logo1')->move(public_path('images/logo'), $logo1Name);
            $game->logo1 = 'images/logo/' . $logo1Name;
        }
    
        if ($request->hasFile('logo2')) {
            $logo2Name = $request->file('logo2')->getClientOriginalName();
            $request->file('logo2')->move(public_path('images/logo'), $logo2Name);
            $game->logo2 = 'images/logo/' . $logo2Name;
        }
    
        if ($game->save()) {
            // Si le jeu est enregistré avec succès, définissez un message de succès
            Session::flash('success', 'Match enregistré avec succès.');
        } else {
            // Si une erreur survient lors de l'enregistrement du jeu, définissez un message d'erreur
            Session::flash('error', 'Une erreur est survenue lors de l\'enregistrement du match.');
        }
    
        // Rediriger l'utilisateur vers une page de confirmation ou une autre page appropriée
        return redirect()->back();
    }
}
