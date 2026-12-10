@extends('layouts.app')

@section('content')
<head>
    <link rel="stylesheet" href="{{ asset('css/reservationtickets.css') }}">
</head>
<div class="container2">
<h2 class="price-table-title">Ticket Price Table</h2>
    <div class="price-table-container">
        <table class="price-table">
        <thead>
                <tr>
                    <th>Match Type</th>
                    <th>CAT 1</th>
                    <th>CAT 2</th>
                    <th>CAT 3</th>
                    <th>CAT 4</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Match d’ouverture</td>
                    <td>450 MAD</td>
                    <td>350 MAD</td>
                    <td>250 MAD</td>
                    <td>150 MAD</td>
                </tr>
                <tr>
                    <td>Matches de groupes</td>
                    <td>350 MAD</td>
                    <td>250 MAD</td>
                    <td>200 MAD</td>
                    <td>100 MAD</td>
                </tr>
                <tr>
                    <td>Huitièmes de finale</td>
                    <td>380 MAD</td>
                    <td>280 MAD</td>
                    <td>230 MAD</td>
                    <td>130 MAD</td>
                </tr>
                <tr>
                    <td>Quarts de finale</td>
                    <td>430 MAD</td>
                    <td>330 MAD</td>
                    <td>230 MAD</td>
                    <td>150 MAD</td>
                </tr>
                <tr>
                    <td>Demi-finales</td>
                    <td>470 MAD</td>
                    <td>370 MAD</td>
                    <td>270 MAD</td>
                    <td>170 MAD</td>
                </tr>
                <tr>
                    <td>Match pour la 3e place</td>
                    <td>400 MAD</td>
                    <td>340 MAD</td>
                    <td>240 MAD</td>
                    <td>160 MAD</td>
                </tr>
                <tr>
                    <td>Finale</td>
                    <td>500 MAD</td>
                    <td>450 MAD</td>
                    <td>300 MAD</td>
                    <td>200 MAD</td>
                </tr>
            </tbody>
        </table>

        <div class="stadium-image-container">
            <h2 class="stadium-image-title">Catégories de billets</h2>
            <img src="{{ asset('images/image de stade.png') }}" alt="Stadium Layout" class="stadium-image">
        </div>    
    </div>
    <div class="container1">
        <div class="confirmation-box">
            <h1>Confirmation de Réservation</h1>
            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @else
                <div class="match-details">
                <h2>{{ $match['team1'] }} vs {{ $match['team2'] }}</h2>
                    <p><strong>Date :</strong> {{ $match['date'] }}</p>
                    <p><strong>Stade :</strong> {{ $match['stade'] }}</p>
                    <p><strong>Stage :</strong> {{ $match['stage'] }}</p>

                </div>
                <div class="confirmation-form">
                    <form action="{{ route('confirm-reservation') }}" method="POST" class="form">
                        @csrf
                        <div class="form-group flex-column">
                            <label for="name">Nom :</label>
                            <div class="inputForm">
                                <input type="text" id="name" name="name" class="input" required>
                            </div>
                        </div>
                        <div class="form-group flex-column">
                            <label for="prenom">Prénom :</label>
                            <div class="inputForm">
                                <input type="text" id="prenom" name="prenom" class="input" required>
                            </div>
                        </div>
                        <div class="form-group flex-column">
                            <label for="email">Email :</label>
                            <div class="inputForm">
                                <input type="email" id="email" name="email" class="input" required>
                            </div>
                        </div>
                        <div class="form-group flex-column">
                            <label for="category">Catégorie :</label>
                            <div class="inputForm">
                                <select id="category" name="category" class="input" required>
                                    <option class="orange" value="C1">C1</option>
                                    <option class="red" value="C2">C2</option>
                                    <option class="blue" value="C3">C3</option>
                                    <option class="green" value="C4">C4</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group flex-column">
                            <label for="number_of_tickets">Nombre de Billets :</label>
                            <div class="inputForm">
                                <input type="number" id="number_of_tickets" name="number_of_tickets" class="input" required>
                            </div>
                        </div>
                        <div class="form-group flex-column">
                            <label for="prix">Prix :</label>
                            <div class="inputForm">
                                <input type="number" step="0.01" id="prix" name="prix" class="input" readonly required>
                            </div>
                        </div>
                        <button type="submit" class="button-submit">Confirmer la Réservation</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const categorySelect = document.getElementById('category');
        const numberOfTicketsInput = document.getElementById('number_of_tickets');
        const priceInput = document.getElementById('prix');

        const matchStage = "{{ $match['stage'] }}";

        const stagePrices = {
            'ouverture': { 'C1': 450, 'C2': 350, 'C3': 250, 'C4': 150 },
            'group_stage': { 'C1': 350, 'C2': 250, 'C3': 200, 'C4': 100 },
            'round_of_16': { 'C1': 380, 'C2': 280, 'C3': 230, 'C4': 130 },
            'quarter_finals': { 'C1': 430, 'C2': 330, 'C3': 230, 'C4': 150 },
            'semi_finals': { 'C1': 470, 'C2': 370, 'C3': 270, 'C4': 170 },
            'final_stage': { 'C1': 500, 'C2': 450, 'C3': 300, 'C4': 200 }
        };

        
        const categoryColors = {
            'C1': 'orange',
            'C2': 'red',
            'C3': 'blue',
            'C4': 'green'
        };

        const categoryPrices = stagePrices[matchStage] || {};

        function updatePriceAndColor() {
            const category = categorySelect.value;
            const numberOfTickets = parseInt(numberOfTicketsInput.value, 10) || 0;
            const pricePerTicket = categoryPrices[category] || 0;
            const totalPrice = pricePerTicket * numberOfTickets;
            priceInput.value = totalPrice.toFixed(2);

            categorySelect.style.backgroundColor = categoryColors[category] || 'white';
        }

        categorySelect.addEventListener('change', updatePriceAndColor);
        numberOfTicketsInput.addEventListener('input', updatePriceAndColor);

        updatePriceAndColor();
    });
</script>
@endsection
