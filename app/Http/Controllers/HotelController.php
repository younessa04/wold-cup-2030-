<?php
namespace App\Http\Controllers;


use App\Models\Hotel;
use App\Models\HotelBooking;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class HotelController extends Controller
{
    /**
     * Display the hotel form.
     *
     * @return \Illuminate\Contracts\View\View
     * 
     * 
     */
    

     public function index()
    {
        // Fetch all hotels from the database
        $hotels = Hotel::all();
        
        // Pass the fetched hotels to the welcome view
        return view('welcome', compact('hotels'));
    }
    public function showHotelForm()
    {
        
        return view('hotel.store'); // Assuming you have a Blade view at resources/views/hotel/form.blade.php
    }


    public function showHotels()
{
    $hotels = Hotel::all();
    return view('hotels', ['hotels' => $hotels]);
}

    public function store(Request $request)
    {
        // Validate the form data
        $request->validate([
            'name' => 'required|string',
            'city_name' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'description' => 'required|string',
            'image' => 'required|image',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imageName = $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images'), $imageName);

            $imagePath = 'images/hotels/' . $imageName;
        } else {
            $imagePath = null;  
        }

        // Create a new hotel instance and save it to the database
        Hotel::create([
            'name' => $request->get('name'),
            'city_name' => $request->get('city_name'),
            'latitude' => $request->get('latitude'),
            'longitude' => $request->get('longitude'),
            'description' => $request->get('description'),
            'image' => $imagePath,
        ]);

        // Redirect or return a response as needed
        return redirect()->route('Explorer')->with('success', 'Hotel added successfully!');
    }

    public function modifyHotel()
    {
        // Retrieve hotels from the database
        $hotels = Hotel::all(); // Assuming your model is named Hotel

        return view('modifyHotel', ['hotels' => $hotels]);
    }
    public function edit($id)
    {
        $hotel = Hotel::find($id);

        // You can pass $hotel data to a view for editing

        return view('editHotel', ['hotel' => $hotel]);
    }
    

    public function deleteHotel()
    {
        // Retrieve hotels from the database
        $hotels = Hotel::all(); // Assuming your model is named Hotel

        return view('deleteHotel', ['hotels' => $hotels]);
    }

    public function destroy($id)
    {
        $hotel = Hotel::find($id);
        $hotel->delete();

        return redirect()->route('deleteHotel')->with('success', 'Hotel deleted successfully');
    }

    
    
    public function getHotelsByCity($city)
    {
        $hotels = Hotel::where('city_name', $city)->get();

        return response()->json($hotels);
    }



    public function update(Request $request, $id)
{
    // Validate the request data
    $request->validate([
        'name' => 'required|string|max:255',
        'city_name' => 'required|string|max:255',
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
        'description' => 'nullable|string', // Add validation rules for other fields as needed
    ]);

    // Find the hotel by ID
    $hotel = Hotel::findOrFail($id);

    // Update the hotel information
    $hotel->update([
        'name' => $request->input('name'),
        'city_name' => $request->input('city_name'),
        'latitude' => $request->input('latitude'),
        'longitude' => $request->input('longitude'),
        'description' => $request->input('description'), // Update other fields as needed
    ]);

    // Redirect back to the previous page
    return redirect()->back()->with('success', 'Hotel information updated successfully.');
}

public function storre(Request $request)
{
    $booking = new HotelBooking();
    
    $booking->hotel_id = $request->input('hotelId');
    $booking->name = $request->input('name');
    $booking->email = $request->input('email');
    $booking->check_in_date = $request->input('checkInDate');
    $booking->check_out_date = $request->input('checkOutDate');
    $booking->adults = $request->input('adults');
    $booking->children = $request->input('children');
    $booking->payment_method = $request->input('payment');
    $booking->save();

    // You can add additional logic here, such as sending confirmation emails

    return redirect()->route('ticket.show', $booking->id)->with('success', 'Booking submitted successfully!');
}
 // Import the Hotel model at the top of your controller file

public function show($bookingId)
{
    // Retrieve the booking information
    $booking = HotelBooking::findOrFail($bookingId);

    // Retrieve the associated hotel information using the hotel_id
    $hotel = Hotel::findOrFail($booking->hotel_id);

    // Pass both booking and hotel data to the view
    return view('ticket', compact('booking', 'hotel'));
}




    /**
     * Store hotel information.
     *
     * \Illuminate\Http\Response
     */
    
}