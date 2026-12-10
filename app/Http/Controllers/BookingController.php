<?php

// app/Http/Controllers/BookingController.php

namespace App\Http\Controllers;
use App\Models\Category;


use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        // Fetch categories and their information from the database
        // You can use Eloquent models to interact with your database

        $categories = Category::all(); // Assuming you have a Category model

        return view('bbooking', compact('categories'));
    }

    public function submitBooking(Request $request)
{
    // Handle the submitted booking form
    // You can validate the form data, save it to the database, etc.

    // Redirect back or to a confirmation page
    return redirect()->route('booking')->with('success', 'Booking submitted successfully!');
}

}

