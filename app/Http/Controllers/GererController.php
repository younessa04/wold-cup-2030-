<?php

namespace App\Http\Controllers;
use App\Models\Hotel;
use Illuminate\Http\Request;

class GererController extends Controller
{
    public function index()
    {
        return view('Gerer');
    }
    public function destroy($id)
    {
        $hotel = Hotel::find($id);

        if (!$hotel) {
            // Handle the case where the hotel is not found
            return redirect()->route('deleteHotel')->with('error', 'Hotel not found.');
        }

        $hotel->delete();

        return redirect()->route('deleteHotel')->with('success', 'Hotel deleted successfully');
    }
}
