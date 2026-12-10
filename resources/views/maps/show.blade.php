@extends('layouts.app')
@section('content')
<head>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-wJkZ5v8AqCqQkXgk8Mj9WrPwlk/YC5IuZOTLylDzOUm11Y2HgxrgjtW9JvZ53fegj2AMw+0N1PpBKKcJcsKNgw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <!-- Add jQuery if not already included -->
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <style>
        
        .user-location {
            background: #fff;
            border: 2px solid #000; /* Change #000 to your desired border color */
            border-radius: 10px;
        }


        /* Style for the back-to-top button */
    #back-to-top {
        position: fixed;
        bottom: 20px;
        right: 20px;
        display: none;
        
        
        
        background: #005AA7;  /* fallback for old browsers */
background: -webkit-linear-gradient(to right, #FFFDE4, #005AA7);  /* Chrome 10-25, Safari 5.1-6 */
background: linear-gradient(to right, #FFFDE4, #005AA7); /* W3C, IE 10+/ Edge, Firefox 16+, Chrome 26+, Opera 12+, Safari 7+ */

        


  width: 50px;
  height: 50px;
  border-radius: 50%;
  background-color: rgb(20, 20, 20);
  border: none;
  font-weight: 600;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0px 0px 0px 4px rgba(180, 160, 255, 0.253);
  cursor: pointer;
  transition-duration: 0.3s;
  overflow: hidden;
  
}

.svgIcon {
  width: 12px;
  transition-duration: 0.3s;
}

.svgIcon path {
  fill: white;
}

#back-to-top:hover {
  width: 140px;
  border-radius: 50px;
  transition-duration: 0.3s;
  background-color: rgb(181, 160, 255);
  align-items: center;
}

#back-to-top:hover .svgIcon {
  /* width: 20px; */
  transition-duration: 0.3s;
  transform: translateY(-200%);
}

#back-to-top::before {
  position: absolute;
  bottom: -20px;
  right: 30px;
  content: "Back to Top";
  color: white;
  /* transition-duration: .3s; */
  font-size: 0px;
}

#back-to-top:hover::before {
  font-size: 13px;
  opacity: 1;
  bottom: unset;
  /* transform: translateY(-30px); */
  transition-duration: 0.3s;
}
/* Modal styles */
.modal {
        display: none;
        position: fixed;
        z-index: 1;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.4); /* Background color with transparency */
    }

    .modal-content {
        background-color: white;
        margin: 25% auto;
        padding: 20px;
        border: 1px solid red; /* Red border */
        width: 50%;
        text-align: center;
    }

    /* Button container */
    .button-container {
        margin-top: 20px;
    }

    /* Button styles */
    .button-container {
        background-color: white;
        border: 1px solid red; /* Red border */
        color: red;
        padding: 10px 20px;
        margin: 0 10px;
        cursor: pointer;
    }

    .button-container:hover {
        background-color: red;
        color: white;
    }
    </style>
</head>

<body style="margin-top: 1%;" >
    
    <div id="app">
        <div class="container1">
        

        <div id="map" style=" position: absolute;">
        <div class="city-and-buttons-container">
    <div class="city-name-block">
        <h1>Show Map for {{ $city }}</h1>
    </div>
    <div class="buttons-wrapper">
        <div class="button">
            <button onclick="showRoute()"><i class="fas fa-route"></i> Route</button>
        </div>
        <div class="button">
            <button onclick="hideRoute()"><i class="fas fa-eye-slash"></i>  Route</button>
        </div>
        <div class="button">
            <button onclick="showStade()"><i class="fas fa-stadium"></i>  Stadium</button>
        </div>
        <div class="button">
            <button id="showHotelsButton"><i class="fas fa-hotel"></i>  Hotels</button>
        </div>
        <div class="button">
            <button onclick="showTransport('{{ $city }}')"><i class="fas fa-bus"></i>  Transport </button>
        </div>
        <div class="button">
            <button onclick="showTrains()">
                <i class="fas fa-train"></i> Show Trains
            </button>
        </div>

    </div>


</div>


        </div>
        
        <!-- Add the button in your HTML -->
        
        
        </div>
       

        <div id="bookingForm" class="booking-form" style="margin-top:720px; z-index:  -1;">
    <h2>Booking Form</h2>
    <form id="hotelBookingForm" action="{{ route('hotel.booking.store') }}" method="POST" onsubmit="return showConfirmation()" >
        @csrf
        <input type="hidden" id="hotelId" name="hotelId">
        <p>Welcome to <span id="hotelName"></span>! You can book now.</p>
        <!-- Add an img tag to display hotel image -->
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" class="form-control" required><br>
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" class="form-control" required><br>
        <label for="checkInDate">Check-in Date:</label><br>
        <input type="date" id="checkInDate" name="checkInDate" class="form-control" required><br>
        <label for="checkOutDate">Check-out Date:</label><br>
        <input type="date" id="checkOutDate" name="checkOutDate" class="form-control" required><br>
        <label for="adults">Adults:</label><br>
        <input type="number" id="adults" name="adults" min="1" class="form-control" required><br>
        <label for="children">Children:</label><br>
        <input type="number" id="children" name="children" min="0" class="form-control" required><br>
        <label for="payment">Payment Method:</label><br>
        <select id="payment" name="payment" class="form-control" required>
            <option value="">Select Payment Method</option>
            <option value="Cash">Cash</option>
            <option value="Credit card">Credit card</option>
            <option value="Debit card">Debit card</option>
            <option value="Electronic funds transfer (EFT)">Electronic funds transfer (EFT)</option>
            <option value="Direct deposit">Direct deposit</option>
            <option value="PayPal">PayPal</option>
            <option value="Venmo">Venmo</option>
            <option value="Apple Pay">Apple Pay</option>
            <option value="Google Pay">Google Pay</option>
        </select><br>
        <button type="submit" class="submit-btn">Submit Booking</button>
        <button  class="submit-btn" onclick="closeBookingForm()">Close Form</button>
    </form>
</div>

<div id="confirmationModal" class="modal" style="display: none;">
            <div class="modal-content">
            <p>Are you sure you want to book in ?</p>
            <div class="button-container">
            <button id="confirmYes">Yes</button>
            <button id="confirmCancel">Cancel</button>
        </div>
    </div>
</div>

<button   id="back-to-top" onclick="backToTop()">
  <svg class="svgIcon" viewBox="0 0 384 512">
    <path
      d="M214.6 41.4c-12.5-12.5-32.8-12.5-45.3 0l-160 160c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L160 141.2V448c0 17.7 14.3 32 32 32s32-14.3 32-32V141.2L329.4 246.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3l-160-160z"
    ></path>
  </svg>
</button>

        <script>
            

function closeBookingForm() {
        var bookingForm = document.getElementById('bookingForm');
        bookingForm.style.display = 'none'; // Hide the form
    }
    function showConfirmation() {
        var modal = document.getElementById("confirmationModal");
        modal.style.display = "block";

        return false; // Prevent form submission until confirmation
    }

    document.getElementById("confirmYes").addEventListener("click", function() {
        document.getElementById("hotelBookingForm").submit(); // Submit the form
    });

    document.getElementById("confirmCancel").addEventListener("click", function() {
        var modal = document.getElementById("confirmationModal");
        modal.style.display = "none"; // Hide the modal
    });

            var map = L.map('map').setView([0, 0], 2);
            var routingControl;

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(map);

            var cities = {
    'Agadir': { lat: 30.4278, lon: -9.5982, gare: { lat: 30.41666499298989, lon:-9.565891007621639 } },
    'Casa': { lat: 33.5731, lon: -7.5898, gare: {lat: 33.605508809009365,lon: -7.612958243595598 } },
    'Rabat': { lat: 33.989974189376504, lon: -6.864476395554812, gare: { lat:34.01723172192524, lon:-6.835512138455947 } },
    'Fes': { lat: 34.02450446375382, lon: -5.049809400004893, gare: { lat:34.04749745562539, lon:-5.0053049460958725 } },
    'Marrakech': { lat: 31.652424101889025, lon: -8.055922207231415, gare: { lat: 31.63077213456399, lon:-8.017245776885582 } },
    'Tanger': { lat: 35.75766238500539, lon: -5.852978023259888, gare: { lat: 35.77162512626914, lon:-5.786029519033651 } }
};


            var stades = {
                'Rabat': { lat: 33.96010426917892, lon: -6.88904664064803, image: 'images/stade/Stade-Rabat.jpg' },
                'Casa': { lat: 33.58233786438235, lon: -7.647421247967237, image: 'images/stade/honneur.jpg' },
                'Agadir': { lat: 30.427658746658764, lon: -9.540239275083202, image: 'images/stade/stade Adrar.png' },
                'Fes': { lat: 34.00284005079194, lon: -4.9690310681695244, image: 'images/stade/stade-de-fes.jpeg' },
                'Marrakech': { lat: 31.70719610697233, lon: -7.98073576153899, image: 'images/stade/marrakech.jpg' },
                'Tanger': { lat: 35.741327178863656, lon: -5.8580621621656865, image: 'images/stade/Bettota.jpg' }
            };

            var busStations = {
            'Rabat': [
                { name: 'Btana-v', lat: 34.04781547219137, lon: -6.801425561883652, buses: ['L2', 'L4', 'L10', 'L26'] },
                { name: 'Provence Temara', lat: 33.9357763529394, lon: -6.929718366785325, buses: ['L30', 'L32H'] },
                { name: 'Station de bus Al Massira', lat: 33.987601898502355, lon: -6.892639508764806 },
                { name: 'Commune Urbn Temara', lat: 33.93469038425021, lon: -6.911458975835405, buses: ['L32H', 'L303'] },
                { name: 'Ent Plage Skhirat-v', lat: 33.872393138130164, lon: -7.0554757145220774, buses: ['L33'] },
                { name: 'RTM', lat: 33.92546153411609, lon: -6.823469254241383, buses: ['L8'] },
                { name: 'Ambassade Libia-v', lat: 33.990839947834054, lon: -6.835766965890361, buses: ['L9', 'L37', 'L37B', 'L104'] },
                { name: 'Arrêt Chefchaouni', lat: 33.955677394255304, lon: -6.887998587315606, buses: ['L15'] },
                { name: 'Commune Ain atiq-V', lat: 33.90554208000567, lon: -6.953229909389419, buses: ['L34', 'L37', 'L39', 'L303'] },
                { name: 'Avenue de caire', lat: 33.92719504074901, lon: -6.918210989118214, buses: ['L6', 'L31'] },
                { name: 'Av Al Menzeh', lat: 33.988135650911076, lon: -6.899671560739341, buses: ['L33', 'L101'] }
            ],
            'Marrakech': [
                { name: 'Sidi Ghanem', lat: 31.68999669840828, lon: -8.063557150679266, buses: ['L15', 'L16'] },
                { name: 'Quartier Industriel 1', lat: 31.679771434690757, lon: -8.04879427252572, buses: ['L15'] },
                { name: 'Saada', lat: 31.678310590784978, lon: -8.017208579732083, buses: ['L7', 'L12', 'L13', 'L18'] },
                { name: 'Malizia', lat: 31.671882604548387, lon: -8.011028770272459, buses: ['L7', 'L13', 'L18', 'L36', 'L37'] },
                { name: 'Cité Universitaire', lat: 31.668376242699708, lon: -8.000385765091995, buses: ['L7', 'L13', 'L18'] },
                { name: 'St Olibya', lat: 31.635351511010693, lon: -8.068020346400106, buses: ['L5', 'L22', 'L27', 'L43'] },
                { name: 'Ibn Toumert', lat: 31.635059204372112, lon: -8.047420981534689, buses: ['L5', 'L9', 'L10', 'L13', 'L22'] },
                { name: 'Quartier Bayard', lat: 31.63915141370876, lon: -8.027851584912547, buses: ['L3', 'L6'] },
                { name: 'Grand Poste', lat: 31.639443707485132, lon: -8.0106854475247, buses: ['L1', 'L3', 'L6', 'L16', 'L23'] },
                { name: 'Lmppe', lat: 31.62570490689372, lon: -7.9742932362624686, buses: ['L6', 'L7', 'L9', 'L20'] },
                { name: 'Hay Ryad', lat: 31.614067583113986, lon: -7.972936371406695, buses: ['L6', 'L20'] },
                { name: 'Sidi Mimoun Region', lat: 31.633627069851197, lon: -7.994728790906942, buses: ['L24', 'L25', 'L33', 'L35'] },
                { name: 'Gros Marche', lat: 31.663785327890732, lon: -7.9919135660826255, buses: ['L11'] },
                { name: 'Sidi Moussa', lat: 31.55144058676785, lon: -7.966832565002241, buses: ['L25', 'L251'] }
            ],
            'Tanger': [
                { name: 'Entree De Bouhceine', lat: 35.72966993042059, lon: -5.803699496267638, buses: ['L11', 'L1', 'L6', 'L14'] },
                { name: 'Bougdour', lat: 35.66693708393712, lon: -5.855541231178932, buses: ['L10'] },
                { name: 'Km. 9', lat: 35.731899522931904, lon: -5.874423982305561, buses: ['L9A', 'L2', 'L8', 'L9', 'L10'] },
                { name: 'Centre Comercial', lat: 35.73245691130729, lon: -5.888500214963594, buses: ['L9A', 'L2', 'L8', 'L9', 'L10'] },
                { name: 'Hopital Gzenaya', lat: 35.70876446545318, lon: -5.899143220144059, buses: ['L9'] },
                { name: 'Hopital Mohammed Vi', lat: 35.75642092073054, lon: -5.830135347844919, buses: ['L6'] },
                { name: 'E.n.c.g', lat: 35.7631072636512, lon: -5.84798813072828, buses: ['L1B', 'L2', 'L2A'] },
                { name: 'Marche Centrale', lat: 35.75837116212853, lon: -5.799236300546798, buses: ['L23'] },
                { name: 'Arrondissement', lat: 35.78177033002391, lon: -5.830821993340433, buses: ['L2'] },
                { name: 'Gare Routiere 1', lat: 35.77592118348209, lon: -5.8043861417631515, buses: ['L7', 'L11', 'L12', 'L1'] }
            ],
            'Fes': [
                { 'name': 'Bab Boujloud', 'lat': 34.0911, 'lon': -4.8877, 'buses': ['F1', 'F2', 'F3'] },
                { 'name': 'Jnan Sbil', 'lat': 34.0622, 'lon': -5.0248, 'buses': ['F4', 'F5', 'F6'] },
                { 'name': 'Royal Palace', 'lat': 34.0608, 'lon': -5.0732, 'buses': ['F7', 'F8'] },
                { 'name': 'Batha Square', 'lat': 34.1633, 'lon': -4.9781, 'buses': ['F9', 'F10', 'F11'] },
                { 'name': 'Borj Nord', 'lat': 34.0655, 'lon': -4.9704, 'buses': ['F12', 'F13'] },
                { 'name': 'Qarawiyyin Mosque', 'lat': 34.0604, 'lon': -4.9815, 'buses': ['F14', 'F15'] },
                { 'name': 'Chouara Tannery', 'lat': 34.1661, 'lon': -4.9827, 'buses': ['F16', 'F17'] },
                { 'name': 'Seffarine Square', 'lat': 34.0615, 'lon': -5.0199, 'buses': ['F18', 'F19'] },
                { 'name': 'Al-Attarine Madrasa', 'lat': 34.0607, 'lon': -4.9813, 'buses': ['F20', 'F21'] },
                { 'name': 'Bab Ftouh', 'lat': 34.0638, 'lon': -5.0751, 'buses': ['F22', 'F23'] },



                { 'name': 'Bab Boujloud', 'lat': 33.9911, 'lon': -5.0877, 'buses': ['F1', 'F2', 'F3'] },
                { 'name': 'Jnan Sbil', 'lat': 33.9922, 'lon': -5.0248, 'buses': ['F4', 'F5', 'F6'] },
                { 'name': 'Royal Palace', 'lat': 33.9908, 'lon': -5.0732, 'buses': ['F7', 'F8'] },
                { 'name': 'Batha Square', 'lat': 33.9633, 'lon': -5.0781, 'buses': ['F9', 'F10', 'F11'] },
                { 'name': 'Borj Nord', 'lat': 34.000, 'lon': -5.3704, 'buses': ['F12', 'F13'] },
                { 'name': 'Qarawiyyin Mosque', 'lat': 33.9994, 'lon': -4.9995, 'buses': ['F14', 'F15'] },
                { 'name': 'Chouara Tannery', 'lat': 33.9901, 'lon': -4.9827, 'buses': ['F16', 'F17'] },
                { 'name': 'Seffarine Square', 'lat': 33.9615, 'lon': -5.0199, 'buses': ['F18', 'F19'] },
                { 'name': 'Al-Attarine Madrasa', 'lat': 33.9907, 'lon': -4.9813, 'buses': ['F20', 'F21'] },
                { 'name': 'Bab Ftouh', 'lat': 33.9938, 'lon': -5.0791, 'buses': ['F22', 'F23'] }




            ],
            'Casa': [
    { 'name': 'Hassan II Mosque', 'lat': 33.5731, 'lon': -7.5998, 'buses': ['C1', 'C2', 'C3'] },
    { 'name': 'Morocco Mall', 'lat': 33.5731, 'lon': -7.6898, 'buses': ['C4', 'C5', 'C6'] },
    { 'name': 'Ain Diab', 'lat': 33.5731, 'lon': -7.5198, 'buses': ['C7', 'C8'] },
    { 'name': 'Corniche', 'lat': 33.5731, 'lon': -7.5298, 'buses': ['C9', 'C10', 'C11'] },
    { 'name': 'Old Medina', 'lat': 33.5731, 'lon': -7.5398, 'buses': ['C12', 'C13'] },
    { 'name': 'Habous Quarter', 'lat': 33.5731, 'lon': -7.5818, 'buses': ['C14', 'C15'] },
    { 'name': 'Casa Port', 'lat': 33.5731, 'lon': -7.5018, 'buses': ['C16', 'C17'] },
    { 'name': 'Casa Voyageurs', 'lat': 33.5731, 'lon': -7.5898, 'buses': ['C18', 'C19'] },
    { 'name': 'Central Market', 'lat': 33.5731, 'lon': -7.6098, 'buses': ['C20', 'C21'] },
    { 'name': 'Royal Palace of Casablanca', 'lat': 33.5931, 'lon': -7.5999, 'buses': ['C22', 'C23'] }
]


            
        };
            var cityName = "{{ $city }}";
            var cityCoordinates = cities[cityName];
            var routePolyline = null;
            document.getElementById('showHotelsButton').addEventListener('click', function () {
                showHotelsOnMap(cityName);
            });

            if (cityCoordinates) {
                map.setView([cityCoordinates.lat, cityCoordinates.lon], 13);

                L.marker([cityCoordinates.lat, cityCoordinates.lon]).addTo(map)
                    .bindPopup(cityName)
                    .openPopup();
            } else {
                console.error('Coordinates not available for the clicked city.');
            }

            var transportMarkers = []; // Global variable to store markers representing bus stations



 // Function to scroll back to the top
 function backToTop() {
        window.scrollTo({ top: 100, behavior: 'smooth' });
    }

    // Show/hide back-to-top button based on scroll position
    window.onscroll = function() {
        var button = document.getElementById("back-to-top");
        if (document.body.scrollTop > 20 || document.documentElement.scrollTop > 20) {
            button.style.display = "block";
        } else {
            button.style.display = "none";
        }
    };




function showTransport(cityName) {
    var formattedCityName = cityName.trim(); // Trim any leading or trailing spaces
    var cityStations = busStations[formattedCityName];

    if (cityStations) {
        // If transport markers are already added, remove them
        if (transportMarkers.length > 0) {
            transportMarkers.forEach(marker => map.removeLayer(marker));
            transportMarkers = []; // Clear the array
            return; // Exit the function
        }

        map.setView([cityCoordinates.lat, cityCoordinates.lon], 13); // Set the view to the city coordinates

        cityStations.forEach(station => {
            var popupContent = `<strong>${station.name}</strong><br>`;
            if (station.buses) {
                popupContent += `<strong>Buses:</strong> ${station.buses.join(', ')}<br>`;
            }
            var marker = L.marker([station.lat, station.lon], {
                icon: L.icon({ 
                    iconUrl: '{{ asset("images/bus.png") }}',  
                    iconSize: [38, 32],
                    className: 'leaflet-marker-icon bus-icon' // Add custom class
                })
            }).bindPopup(popupContent).addTo(map);

            transportMarkers.push(marker); // Add the marker to the array
        });
    } else {
        alert('Bus stations not available for the selected city.');
    }
}


var stadeMarker;
var stadeMarkerVisible = false;

function showStade() {
    var stadeInfo = stades[cityName];

    if (stadeInfo) {
        if (!stadeMarker) {
            // Create the marker only if it doesn't exist
            stadeMarker = L.marker([stadeInfo.lat, stadeInfo.lon])
                .bindPopup(`<strong style="font-size: 20px;">${cityName} Stade</strong><br><img src="/${stadeInfo.image}" alt="${cityName} Stade" width="200" height="150">`);
        }

        // Toggle the visibility of the stade marker
        if (stadeMarkerVisible) {
            map.removeLayer(stadeMarker);
        } else {
            stadeMarker.addTo(map).openPopup();
        }
        
        // Update visibility status
        stadeMarkerVisible = !stadeMarkerVisible;
    } else {
        console.error('Stade information not available for the clicked city.');
    }
}

// Define trainMarker globally
var trainMarker;
var trainMarkerVisible = false;

function showTrains() {
    var cityData = cities[cityName];
    var cityCoordinates = cityData ? cityData.gare : null;
    if (cityCoordinates) {
        // Check if the train station marker is already added to the map
        if (!trainMarker) {
            // Customize the icon for the train station marker
            var trainIcon = L.icon({ 
                iconUrl: '{{ asset("images/train.png") }}',  
                iconSize: [48, 60],
                className: 'leaflet-marker-icon train-icon' // Add custom class
            });

            // Add a marker for the train station (gare) of the selected city
            trainMarker = L.marker([cityCoordinates.lat, cityCoordinates.lon], { icon: trainIcon });
            
            // Bind a popup to the train marker with a link to the ONCF website
            var popupContent = '<div style="text-align: center;">' + // Center align content
                                '<h3 style="margin-bottom: 10px;">Visit ONCF Website</h3>' + // Add heading
                                '<a href="https://www.oncf.ma/fr/" target="_blank" style="text-decoration: none; color: #007bff;">ONCF Website</a>' + // Style link
                                '</div>'; // Close div
            trainMarker.bindPopup(popupContent);
        }
        
        // Toggle the visibility of the train station marker
        if (trainMarkerVisible) {
            map.removeLayer(trainMarker);
            trainMarkerVisible = false;
        } else {
            trainMarker.addTo(map).openPopup();
            trainMarkerVisible = true;
        }
    } else {
        console.error('Train station coordinates not available for the selected city.');
    }
}






            // Define a global variable to hold the reference to the route polyline


function showRoute() {
    if ('geolocation' in navigator) {
        navigator.geolocation.getCurrentPosition(function(position) {
            var userCoordinates = {
                lat: position.coords.latitude,
                lon: position.coords.longitude
            };

            // Add a marker for the user's location
            L.marker([userCoordinates.lat, userCoordinates.lon], {
                icon: L.icon({
                    iconUrl: '{{ asset("images/userpo.png") }}',
                    iconSize: [40, 40],
                    className: 'user-location'
                })
            }).addTo(map)
            .bindPopup('User')
            .openPopup();

            // Create a routing control without adding it to the map
            var routingControl = L.Routing.control({
                waypoints: [
                    L.latLng(userCoordinates.lat, userCoordinates.lon),
                    L.latLng(cityCoordinates.lat, cityCoordinates.lon)
                ],
                routeWhileDragging: true, // Show the route while dragging the waypoints
                show: false // Do not add the control to the map
            });

            // Listen for the 'routesfound' event to access the route(s)
            routingControl.on('routesfound', function(e) {
                var routes = e.routes;
                routes.forEach(function(route) {
                    // Add the route polyline to the map and store the reference
                    routePolyline = L.polyline(route.coordinates, {color: 'blue'}).addTo(map);
                });
            });

            // Fire the routing calculation
            routingControl.route();

        }, function(error) {
            console.error('Error getting user location:', error);
        });
    }
}

function hideRoute() {
    // Remove the route polyline from the map if it exists
    if (routePolyline) {
        map.removeLayer(routePolyline);
        routePolyline = null; // Reset the reference
    }
}





     


                var hotelMarkers = []; // Global variable to store markers representing hotels

function showHotelsOnMap(city) {
    $.ajax({
        url: `/get-hotels/${city}`,
        method: 'GET',
        success: function (data) {
            if (data.length > 0) {
                // If hotel markers are already added, remove them
                if (hotelMarkers.length > 0) {
                    hotelMarkers.forEach(marker => map.removeLayer(marker));
                    hotelMarkers = []; // Clear the array
                    return; // Exit the function
                }

                displayHotelsOnMap(data);
            } else {
                alert('No hotels found for this city.');
            }
        },
        error: function (error) {
            console.error('Error fetching hotel data:', error);
        }
    });
}

function displayHotelsOnMap(hotels) {
    hotels.forEach(hotel => {
        var popupContent = `<strong>${hotel.name}</strong><br>`;
        if (hotel.rating) {
            popupContent += `<strong>Rating:</strong> ${hotel.rating}<br>`;
        }
        if (hotel.address) {
            popupContent += `<strong>Address:</strong> ${hotel.address}<br>`;
        }
        L.marker([hotel.lat, hotel.lon]).bindPopup(popupContent).addTo(map);
    });
}
 // Function to display hotels on the map
 function displayHotelsOnMap(hotels) {
        // Clear existing markers
        map.eachLayer(layer => {
            if (layer instanceof L.Marker) {
                map.removeLayer(layer);
            }
        });

        // Check if there are hotels
        if (hotels.length === 0) {
            alert('No hotels found for this city.');
            return;
        }

        // Display markers for each hotel
        hotels.forEach(hotel => {
            if (hotel.latitude && hotel.longitude) {
                // Create a popup content with hotel name, description, image, and booking form
                const popupContent = `
                    <strong style="font-size: 14px;">${hotel.name}</strong><br >
                    ${hotel.description}<br>
                    <img src="/${hotel.image}" alt="${hotel.name}" style="max-width: 100%; max-height: 200px;font-size: 20px;"><br>
                    <button style="font-size: 20px;margin-left:25%;" onclick="showBookingForm('${hotel.id}', '${hotel.name}')">Book Now</button>
                `;
                
                // Create a marker with popup content
                L.marker([parseFloat(hotel.latitude), parseFloat(hotel.longitude)])
                    .addTo(map)
                    .bindPopup(popupContent);
            }
        });
    

            }

            $(document).ready(function () {
                $('#showHotelsButton').on('click', function () {
                    showHotelsOnMap(cityName);
                });
            });

// Function to show booking form and scroll to it
function showBookingForm(hotelId, hotelName) {
    // Check if user is logged in
    if (isLoggedIn()) {
        var bookingForm = document.getElementById('bookingForm');
        var hotelNameElement = document.getElementById('hotelName');
        var hotelIdInput = document.getElementById('hotelId');

        // Set hotel id and name in the booking form
        hotelIdInput.value = hotelId;
        hotelNameElement.textContent = hotelName;

        // Toggle the display of the booking form
        if (bookingForm.style.display === 'block') {
            // If form is already visible, just scroll to it
            bookingForm.scrollIntoView({ behavior: 'smooth' });
        } else {
            // If form is hidden, display it and then scroll to it
            bookingForm.style.display = 'block';
            bookingForm.scrollIntoView({ behavior: 'smooth' });
        }
    } else {
        // User is not logged in, display a message or redirect to login page
        alert('Please log in to book.');
        // You can also redirect the user to the login page here if needed
        // window.location.href = '/login';
    }
}


// Function to check if user is logged in
function isLoggedIn() {
    // Make an AJAX request to check the authentication status
    return new Promise((resolve, reject) => {
        $.ajax({
            url: "{{ route('auth.check') }}",
            type: 'GET',
            success: function(response) {
                // Resolve the promise with the authentication status
                resolve(response.isLoggedIn);
                console.log("you are authentifying ");
            },
            error: function(error) {
                // Reject the promise with the error
                reject(error);
                console.log(" you are not authentifying ");
            }
        });
    });
}



            // Function to handle booking submission
            // Function to handle booking submission
            function handleBooking() {
                const hotelId = document.getElementById('hotelId').value;
                const hotelName = document.getElementById('hotelName').textContent;
                const form = document.getElementById('hotelBookingForm');
                const formData = new FormData(form);

                // Send a POST request to the server to store booking information
                axios.post(form.action, formData)
                    .then(function (response) {
                        // Display success message
                        alert(response.data.success);
                        // Close the booking form
                        document.getElementById('bookingForm').style.display = 'none';
                    })
                    .catch(function (error) {
                        // Display error message if any
                        console.error('Error submitting booking:', error);
                        alert('An error occurred while submitting the booking.');
                    });
            }


           

   
        </script>
    </div>

    <div id="world-cup-app"></div>
</body>


@endsection