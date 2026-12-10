@extends('layouts.app')

@section('content')
<head>
<link rel="stylesheet" href="{{ asset('css/style7.css') }}">
</head>

<div class="container2">
    <div class="match-container1">
        <h1>LIST OF MATCHES</h1>
    </div>
    <br>
    @foreach($matches as $match)
        @if(in_array($match->id, [7, 8, 9]))
        <div class="match-container">
            <div class="team-container">
                <div class="team-logos">
                    <img src="{{ asset($match->logo1) }}" alt="{{ $match->team1 }}" width="150">
                    <p>{{ $match->team1 }}</p> <!-- Afficher le nom de l'équipe sous le logo -->
                </div>
            </div>
            <div class="match-details">
                <h2>{{ $match->team1 }} vs {{ $match->team2 }}</h2>
                <br>
                <p>Date: {{ $match->date }}</p>
                <p>Stade: {{ $match->stade }}</p>
            </div>
            <div class="team-container">
                <div class="team-logos">
                    <img src="{{ asset($match->logo2) }}" alt="{{ $match->team2 }}" width="150">
                    <p>{{ $match->team2 }}</p> <!-- Afficher le nom de l'équipe sous le logo -->
                </div>
            </div>
            <form action="{{ route('get-tickets') }}" method="post">
                @csrf
                <input type="hidden" name="team1" value="{{ $match->team1 }}">
                <input type="hidden" name="team2" value="{{ $match->team2 }}">
                <input type="hidden" name="date" value="{{ $match->date }}">
                <input type="hidden" name="stade" value="{{ $match->stade }}">
                <button type="submit">Get Tickets</button>
            </form>
        </div>
        @endif
    @endforeach
</div>
@endsection
