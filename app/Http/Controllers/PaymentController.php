<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\TicketBooking;
use PDF;
class PaymentController extends Controller
{
    public function showPaymentForm(Request $request)
    {
        $booking = $request->session()->get('booking');

        if (!$booking) {
            return redirect()->route('home')->with('error', 'No reservation details found.');
        }

        return view('payment', compact('booking'));
    }

    public function handlePayment(Request $request)
    {
        
        $booking = $request->session()->get('booking');

        if (!$booking) {
            return redirect()->route('home')->with('error', 'No reservation details found.');
        }

        // Handle payment logic here
        // For demonstration purposes, we'll assume the payment is successful

        // Save the ticket booking details to the database
        $ticketBooking = new TicketBooking;
        $ticketBooking->user_id = $booking['user_id'];
        $ticketBooking->match_id = $booking['match_id'];
        $ticketBooking->name = $booking['name'];
        $ticketBooking->prenom = $booking['prenom'];
        $ticketBooking->email = $booking['email'];
        $ticketBooking->category = $booking['category'];
        $ticketBooking->number_of_tickets = $booking['number_of_tickets'];
        $ticketBooking->prix = $booking['prix'];
        $ticketBooking->statut = 'completed';  // Set the status to completed
        $ticketBooking->save();

        $request->session()->forget('booking');

        // Redirect to the download ticket route
        return view('ticketm', compact('ticketBooking'));

        
    }

    

}
