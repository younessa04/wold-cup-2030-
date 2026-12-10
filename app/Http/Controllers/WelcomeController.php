<?php

// app/Http/Controllers/WelcomeController.php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index()
    {
        // Fetch all hotels from the database
        $hotels = Hotel::all();
        
        // Pass the fetched hotels to the welcome view
        return view('welcome', ['hotels' => $hotels]);
    }
}
