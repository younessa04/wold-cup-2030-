@extends('layouts.app')

@section('content')
<head>
    <link rel="stylesheet" href="{{ asset('css/style77.css') }}">
</head>

<div class="container2">
    <div class="arrow left" id="scroll-left">&#9664;</div>
    <div class="arrow right" id="scroll-right">&#9654;</div>

    @foreach(range('A', 'L') as $group)
        <div id="group-{{ $group }}" class="match-container-group {{ $group == 'A' ? 'active' : '' }}">
            <div class="match-container1">
                <h1>LIST OF GROUP {{ $group }} MATCHES</h1>
            </div>
            <br>
            @if(isset($matches[$group]))
                @foreach($matches[$group] as $match)
                    <div class="match-container">
                        <div class="team-container">
                            <div class="team-logos">
                                <img src="{{ asset($match->logo1) }}" alt="{{ $match->team1 }}" width="150">
                                <p>{{ $match->team1 }}</p>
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
                                <p>{{ $match->team2 }}</p>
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
                @endforeach
            @else
                <p>No matches available for Group {{ $group }}.</p>
            @endif
        </div>
    @endforeach
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let currentGroupIndex = 0;
        const groups = document.querySelectorAll('.match-container-group');
        const groupCount = groups.length;

        function updateGroups() {
            groups.forEach((group, index) => {
                if (index === currentGroupIndex) {
                    group.classList.add('active');
                } else {
                    group.classList.remove('active');
                }
            });
        }

        function scrollLeft() {
            groups[currentGroupIndex].classList.remove('active');
            currentGroupIndex = (currentGroupIndex - 1 + groupCount) % groupCount;
            console.log(`Scrolling left: new index ${currentGroupIndex}`);
            updateGroups();
        }

        function scrollRight() {
            groups[currentGroupIndex].classList.remove('active');
            currentGroupIndex = (currentGroupIndex + 1) % groupCount;
            console.log(`Scrolling right: new index ${currentGroupIndex}`);
            updateGroups();
        }

        document.getElementById('scroll-left').addEventListener('click', scrollLeft);
        document.getElementById('scroll-right').addEventListener('click', scrollRight);

        // Initial display setup
        updateGroups();
    });
</script>
@endsection
