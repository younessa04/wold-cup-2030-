<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExplorerController extends Controller
{
    //
    public function index()
{
    $city = "YourCity"; 
    // Replace "YourCity" with the actual city variable or logic to retrieve it
    return view('explorer', compact('city'));
    // Assuming you have a blade view named booking.blade.php
}
}
