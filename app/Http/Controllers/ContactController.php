<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Mail\MailNotify;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        // Validate the form data
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        // Create a new message instance and save it to the database
        Message::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'message' => $request->input('message'),
        ]);

        // Send email notification
        Mail::to('younes213saka@gmail.com')->send(new MailNotify( $request->input('name'), $request->input('email'),$request->input('message')));

        // You can add a success message or redirect the user to another page
        return redirect()->route('Contact')->with('success', 'Message sent successfully!');
    }
   
}
