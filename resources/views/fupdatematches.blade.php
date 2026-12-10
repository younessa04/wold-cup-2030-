@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style6.css') }}">



    <style>

        /* Ensure the form has a flexible layout */
.container form {
    display: flex;
    flex-wrap: wrap;
    flex-direction: column;
  }
  
  /* Style for the label elements */
  .container label {
    display: flex;
    cursor: pointer;
    font-weight: 500;
    position: relative;
    overflow: hidden;
    margin-bottom: 0.375em;
  }
  
  /* Hide the default radio button */
  .container label input {
    position: absolute;
    left: -9999px;
  }
  
  /* Style for the checked radio button */
  .container label input:checked + span {
    background-color: #414181;
    color: white;
  }
  
  /* Style for the inner circle of the checked radio button */
  .container label input:checked + span:before {
    box-shadow: inset 0 0 0 0.4375em #00005c;
  }
  
  /* Style for the span element containing the custom radio button and text */
  .container label span {
    display: flex;
    align-items: center;
    padding: 0.375em 0.75em 0.375em 0.375em;
    border-radius: 99em;
    transition: 0.25s ease;
    color: #414181;
  }
  
  /* Hover effect for the custom radio button */
  .container label span:hover {
    background-color: #d6d6e5;
  }
  
  /* Style for the custom radio button */
  .container label span:before {
    display: flex;
    flex-shrink: 0;
    content: "";
    background-color: #fff;
    width: 1.5em;
    height: 1.5em;
    border-radius: 50%;
    margin-right: 0.375em;
    transition: 0.25s ease;
    box-shadow: inset 0 0 0 0.125em #00005c;
  }
    </style>
</head>
<body>
</html>

<div class="container2">
    @if (Session::has('success') || Session::has('error'))
        <div class="alert {{ Session::has('success') ? 'alert-success' : 'alert-danger' }}">
            {{ Session::has('success') ? Session::get('success') : Session::get('error') }}
        </div>
    @endif
    <div class="container my-container">
        <div class="row justify-content-center my-row">
            <div class="col-md-8 my-col">
                <div class="card">
                    <div class="card-header"><h2>{{ __('Modifier un match') }}</h2></div>
                    <div class="card-body">
                    <form method="POST" action="{{ route('matches.update', ['match' => $selectedMatch->id]) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label for="team1">{{ __('Équipe 1') }}</label>
                                <input type="text" class="form-control" id="team1" name="team1" value="{{ $selectedMatch->team1 }}" required>
                            </div>

                            <div class="form-group">
                            <label for="logo1">{{ __('Logo de l\'équipe 1') }}</label>
                            <input type="file" class="form-control-file" id="logo1" name="logo1" accept="image/*" required>
                        </div>

                            <div class="form-group">
                                <label for="team2">{{ __('Équipe 2') }}</label>
                                <input type="text" class="form-control" id="team2" name="team2" value="{{ $selectedMatch->team2 }}" required>
                            </div>

                            <div class="form-group">
                            <label for="logo2">{{ __('Logo de l\'équipe 2') }}</label>
                            <input type="file" class="form-control-file" id="logo2" name="logo2" accept="image/*" required>
                            </div>

                            <div class="form-group">
                                <label for="date">{{ __('Date du match') }}</label>
                                <input type="date" class="form-control" id="date" name="date" value="{{ $selectedMatch->date }}" required>
                            </div>

                            <div class="form-group">
                                <label for="stade">{{ __('Stade') }}</label>
                                <input type="text" class="form-control" id="stade" name="stade" value="{{ $selectedMatch->stade }}" required>
                            </div>

                            <div class="form-group">
                                <label for="stage">{{ __('Stage du match') }}</label>
                                <div>
                                    <label>
                                        <input type="radio" name="stage" id="ouverture" value="ouverture" {{ $selectedMatch->stage == 'ouverture' ? 'checked' : '' }}>
                                        <span>{{ __('Ouverture') }}</span>
                                    </label>
                                    <label>
                                        <input type="radio" name="stage" id="group_stage" value="group_stage" {{ $selectedMatch->stage == 'group_stage' ? 'checked' : '' }}>
                                        <span>{{ __('Groupe') }}</span>
                                    </label>
                                    <label>
                                        <input type="radio" name="stage" id="round_of_16" value="round_of_16" {{ $selectedMatch->stage == 'round_of_16' ? 'checked' : '' }}>
                                        <span>{{ __('Huitièmes de finale (Round of 16)') }}</span>
                                    </label>
                                    <label>
                                        <input type="radio" name="stage" id="quarter_finals" value="quarter_finals" {{ $selectedMatch->stage == 'quarter_finals' ? 'checked' : '' }}>
                                        <span>{{ __('Quarts de finale (Quarter-finals)') }}</span>
                                    </label>
                                    <label>
                                        <input type="radio" name="stage" id="semi_finals" value="semi_finals" {{ $selectedMatch->stage == 'semi_finals' ? 'checked' : '' }}>
                                        <span>{{ __('Demi-finales (Semi-finals)') }}</span>
                                    </label>
                                    <label>
                                        <input type="radio" name="stage" id="final_stage" value="final_stage" {{ $selectedMatch->stage == 'final_stage' ? 'checked' : '' }}>
                                        <span>{{ __('Finale') }}</span>
                                    </label>
                                </div>
                            </div>

                            <div id="group_selection" class="form-group">
                                <label for="groupe">{{ __('Groupe') }}</label>
                                <select name="groupe" id="groupe" class="form-control" {{ $selectedMatch->stage == 'group_stage' ? 'required' : '' }}>
                                    <option value="">Sélectionner le groupe</option>
                                    @for($i = 65; $i <= 76; $i++)
                                        <option value="{{ chr($i) }}" {{ $selectedMatch->groupe == chr($i) ? 'selected' : '' }}>Groupe {{ chr($i) }}</option>
                                    @endfor
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary"><h3>{{ __('Enregistrer les modifications') }}</h3></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const groupSelection = document.getElementById('group_selection');
        const groupStageRadio = document.getElementById('group_stage');
        const stageRadios = document.querySelectorAll('input[name="stage"]');

        function handleStageSelection() {
            if (groupStageRadio.checked) {
                groupSelection.style.display = 'block';
                document.getElementById('groupe').setAttribute('required', 'required');
            } else {
                groupSelection.style.display = 'none';
                document.getElementById('groupe').removeAttribute('required');
            }
        }

        stageRadios.forEach(radio => {
            radio.addEventListener('change', handleStageSelection);
        });

        handleStageSelection(); // Initial call
    });
</script>

</body>
@endsection
