<?php

namespace App\Http\Controllers;

use App\Models\HotelBooking;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode; // Import the QrCode facade

class TicketController extends Controller
{
    public function show($id)
    {
        // Retrieve the booking information along with the associated hotel information
        $booking = HotelBooking::with('hotel')->findOrFail($id);
        
        // Generate QR code data URI
        $qrCodeDataUri = QrCode::generate(route('ticket.show', $booking->id)); // Example of generating QR code for the ticket URL

        return view('ticket', compact('booking', 'qrCodeDataUri'));
    }
}
