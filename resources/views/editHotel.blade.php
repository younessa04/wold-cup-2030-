<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style11.css') }}">
    <title>Edit Hotel</title>
</head>
<body>
    <div class="login-box">
    <h1>Edit Hotel</h1>

    <form action="{{ route('updateHotel', $hotel->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="user-box">
        <input type="text" id="name" name="name" value="{{ $hotel->name }}" required>
        <label for="name">Hotel Name:</label>
        
        </div>
        
        <div class="user-box">
        <input type="text" id="city_name" name="city_name" value="{{ $hotel->city_name }}" required>
        <label for="city_name">City Name:</label>
        
        </div>
        
        <div class="user-box">
        <input type="text" id="latitude" name="latitude" value="{{ $hotel->latitude }}" required>
        <label for="latitude">Latitude:</label>
        
        </div>
        
        <div class="user-box">
            <input type="text" id="longitude" name="longitude" value="{{ $hotel->longitude }}" required>
        <label for="longitude">Longitude:</label>
        
        </div>
        
        <div class="user-box">
        <label for="description">Description:</label>
        <textarea id="description" name="description" required>{{ $hotel->description }}</textarea>
        </div>
        

        <button type="submit">
            <a >
                <span></span>
                <span></span>
                <span></span>
                <span></span>
                Update Hotel
            </a>
        </button>
    </form>
    </div>
</body>
</html>
