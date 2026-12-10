<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Models\Hotel;
class MapController extends Controller
{
    //
    

    public function index()
    {
        $city = "YourCity";
        $coordinates = $this->getCityCoordinates($city);

        return view('explorer', compact('city', 'coordinates'));
    }

    private function getCityCoordinates($city)
    {
        $apiKey = 'YOUR_GOOGLE_MAPS_API_KEY';
        $response = Http::get("https://maps.googleapis.com/maps/api/geocode/json", [
            'address' => $city,
            'key' => $apiKey,
        ]);

        $data = $response->json();

        if (isset($data['results'][0]['geometry']['location'])) {
            return $data['results'][0]['geometry']['location'];
        }

        return null; // Handle error or use default coordinates
    }
    public function show($city)
    {
        return view('maps.show', ['city' => $city]);
    }

    public function getHotelsForCity($city)
    {
        $hotels = Hotel::where('city_name', $city)->get();
        return response()->json($hotels);
    }



}
