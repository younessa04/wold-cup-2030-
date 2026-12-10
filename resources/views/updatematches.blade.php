@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/choisirmatche.css') }}">
</head>
<body>
</html>
<div class="container2">
    
            <div class="card">
                <div class="card-header"><h1 class="text-center">Modifier un match</h1></div>

                <div class="card-body">
                <form method="GET" action="{{ route('matches.chooseMatch') }}">
    @csrf

   <div class="form-group text-center">
    <label for="team1">Équipe 1 :</label>
    <input type="text" name="team1" id="team1" class="form-control text-center" placeholder="Nom de l'équipe 1">
</div>

<div class="form-group text-center">
    <label for="team2">Équipe 2 :</label>
    <input type="text" name="team2" id="team2" class="form-control text-center" placeholder="Nom de l'équipe 2">
</div>


    <div class="form-group text-center">
        <button type="submit" class="btn btn-primary">Rechercher le match</button>
    </div>
</form>

                </div>
            </div>
        </div>
    </div>
</div>

</div>
@endsection
