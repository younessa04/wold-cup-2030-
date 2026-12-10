<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Game;  // Import the Match model
use App\Models\TicketBooking;  // Import the TicketBooking model

class GetTicketsController extends Controller
{
    public function getTickets(Request $request)
    {
        $match = Game::where('team1', $request->input('team1'))
                    ->where('team2', $request->input('team2'))
                    ->where('date', $request->input('date'))
                    ->where('stade', $request->input('stade'))

                    ->first();
        // Store match details in the session
        $request->session()->put('match', [
            'id' => $match->id,
            'team1' => $match->team1,
            'team2' => $match->team2,
            'date' => $match->date,
            'stade' => $match->stade,
            'stage' => $match->stage // Ensure 'stage' is included
        ]);

        // Redirect to login page if the user is not authenticated
        if (!Auth::check()) {
            $request->session()->put('redirect_after_login', 'booking');
            return redirect()->route('login');
        }

        // Check if the authenticated user is an admin
        if (Auth::user()->role === 'admin') {
            return redirect()->route('home')->with('error', 'Admins cannot book tickets.');
        }

        // If the user is authenticated and not an admin, proceed with booking logic
        return redirect()->route('reservationtickets');
    }
    public function showReservation(Request $request)
    {
        $match = $request->session()->get('match');

        if (!$match) {
            return redirect()->route('home')->with('error', 'No match selected for reservation.');
        }

        return view('reservationtickets', compact('match'));
    }

  
    public function confirmReservation(Request $request)
    {
        $match = $request->session()->get('match');

        if (!$match) {
            return redirect()->route('home')->with('error', 'No match selected for reservation.');
        }

        // Store the ticket booking details in the session
        $request->session()->put('booking', [
            'user_id' => Auth::id(),
            'match_id' => $match['id'],
            'name' => $request->input('name'),
            'prenom' => $request->input('prenom'),
            'email' => $request->input('email'),
            'category' => $request->input('category'),
            'number_of_tickets' => $request->input('number_of_tickets'),
            'prix' => $request->input('prix')
        ]);

        // Redirect to the payment page
        return redirect()->route('pay');
    }
}
