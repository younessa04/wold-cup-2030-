@extends('layouts.app')

@section('content')

<head>
    <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.0.1/model-viewer.min.js"></script>

</head>

<style>
    @import url("https://fonts.googleapis.com/css?family=Sacramento");
    @import url("https://fonts.googleapis.com/css?family=Raleway");
    @import url('https://fonts.googleapis.com/css2?family=Cairo+Play:wght@200..1000&family=Foldit&display=swap');
    body {
        font-family: 'Raleway', sans-serif;
    }

    .title {
        font-family: 'Sacramento', cursive;
        font-size: 2.5em;
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }

    .swiper-container {
        width: 300px;
        height: 400px;
        margin: 0 auto;
    }

    .swiper-slide {
        display: flex;
        justify-content: center;
        align-items: center;
        text-align: center;
        font-size: 18px;
    }

    .row {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
    }

    .col-4 {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        width: 300px;
        height: 450px;
        border: 2px solid black;
        border-radius: 15px;
        margin: 10px;
        padding: 20px;
        background-color: #f9f9f9;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .col-4 img {
        width: 100%;
        height: auto;
        border-radius: 10px;
    }

    .col-4 h2 {
        font-size: 1.5em;
        margin: 10px 0;
    }

    .col-4 p {
        font-size: 1em;
        color: #666;
    }

    .col-4:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .swiper-button-next,
    .swiper-button-prev {
        color: #333;
        background-color: rgba(255, 255, 255, 0.8);
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: background-color 0.3s ease;
    }

    .swiper-button-next:hover,
    .swiper-button-prev:hover {
        background-color: #333;
        color: #fff;
    }

    .img {
        width: 50%;
    }

    .container2 {
        text-align: center;
        margin: auto;
        margin-left: 30px;
        margin-right: 25px;
        margin-top: 15%;
        margin-bottom: 15%;
        min-height: calc(100vh - 20%);
        background-color: antiquewhite;

    }

    .background-image {
    position: relative;
    margin-top: 10%;
    top: 0;
    left: 0;
    width: 100%;
    height: 800px;
    z-index: -1;
    object-fit: cover;
}


.container10 {
  display: flex;
  
  align-items: center;
  justify-content: space-between;
  background-color: #FFDD00;
  padding: 20px;
  margin-left: 10%; /* Centre le conteneur horizontalement */
  margin-right: 10%; /* Centre le conteneur horizontalement */
}
.container101 {
  display: flex;
  color: white;
  align-items: center;
  justify-content: space-between;
  background-color: #E30613;
  padding: 20px;
  margin-left: 10%; /* Centre le conteneur horizontalement */
  margin-right: 10%; /* Centre le conteneur horizontalement */
}

.container102 {
  display: flex;
  
  align-items: center;
  justify-content: space-between;
  background-color: #04A64B;
  padding: 20px;
  margin-left: 10%; /* Centre le conteneur horizontalement */
  margin-right: 10%; 
  font-family: "Cairo Play", sans-serif;
  font-optical-sizing: auto;
  font-size: 3rem;
    line-height: 2;
  font-weight: 800  ;
  font-style: normal;
  font-variation-settings:"slnt" 0;
}
.container10  .text {
  max-width: 70%; /* La moitié de la largeur du conteneur */
}

.container10 .image {
  max-width: 100%;
  width: 100%;
  height: 100%; /* La moitié de la largeur du conteneur */
}
.container102 .image {
  max-width: 100%;
  width: 100%;
  height: 100%; /* La moitié de la largeur du conteneur */
}
.container101 .image {
  max-width: 100%;
  width: 100%;
  height: 100%; /* La moitié de la largeur du conteneur */
}
.container10 img {
  width: 100%;
  height: 100%;
}
.container102 img {
  width: 100%;
  height: 100%;
}

.container101 img {
  width: 100%;
  height: 100%;
}
.text1 {
  font-size: 20px;
  line-height: 2;
}

.text2 {
  font-size: 16px;
  font-style: italic;
  margin-left: 80%; /* Déplace le texte vers la droite */
  margin-right: auto; /* Déplace le texte vers la gauche */
  margin-top: 30px;
}



.container1 {
    position: relative;
    width: 100%;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow: hidden;
}

.background-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    position: absolute;
    top: 0;
    left: 0;
    z-index: -1;
}

.model-viewer {
    margin-top: 80px;
    position: relative;
    z-index: 2;
    width: 60vw;  /* Adjust the size as needed */
    height: 60vh; /* Adjust the size as needed */
    animation: spin 10s linear infinite;  /* Adjust the animation duration as needed */
    transform-style: preserve-3d; /* Ensure the 3D transformations apply correctly */


     /* Ensure the 3D transformations apply correctly */
    box-shadow: 0 0 20px 10px rgba(255, 255, 255, 0.8); /* Adjust the shadow properties as needed */

}

/* Animation keyframes */
@keyframes spin {
    from {
        transform: rotateY(0deg) 
    }
    to {
        transform: rotateY(360deg) 
    }
}

.alert {
    position: fixed;
    width: 40%; /* Position it relative to the viewport */
    top: 100px; /* Adjust the vertical position */
    left: 50%; /* Move it to the center horizontally */
    transform: translateX(-50%); /* Offset it by half of its width */
    z-index: 1000; /* Ensure it appears above other elements */
}




</style>
<div class="alert">@if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
@endif</div>

<div class="container1">

    <model-viewer
    
          src="{{ asset('./images/world_cup_trophy.glb') }}"
        camera-controls
        autoplay
        class="model-viewer">
    </model-viewer>
</div>

<img src="{{ asset('images/world.jpg') }}" class="background-image" alt="Background Image" loading="lazy">


<div class="container2" >

    <div class="tanger">
    <div class="small-container">
        <h2 class="title">Hotels in Tanger</h2>
        <div class="row">
        <div class="swiper-slide">
            @php
                $tangerCount = 0;
            @endphp
            @foreach($hotels as $hotel)
                @if($hotel->city_name === 'Tanger' && $tangerCount < 5)
                    
                        <div class="col-4">
                            <img src="{{ asset($hotel->image) }}" alt="Hotel Image" loading="lazy">
                            <h2>{{ $hotel->name }}</h2>
                            <p>{{ $hotel->city_name }}</p>
                            <p>{{ $hotel->description }}</p>
                        </div>
                    
                    @php
                        $tangerCount++;
                    @endphp
                @endif
            @endforeach
            </div>
        </div>
    </div>
</div>

        <div class="casa">
            <div class="small-container">
                <h2 class="title">Hotels in Casa</h2>
                <div class="row">
                <div class="swiper-slide">
                        @php
                            $casaCount = 0;
                        @endphp
                        @foreach($hotels as $hotel)
                            @if($hotel->city_name === 'Casa' && $casaCount < 5)
                                
                                    <div class="col-4">
                                        <img src="{{ asset($hotel->image) }}" alt="Hotel Image">
                                        <h2>{{ $hotel->name }}</h2>
                                        <p>{{ $hotel->city_name }}</p>
                                        <p>{{ $hotel->description }}</p>
                                    </div>
                                @php
                                    $casaCount++;
                                @endphp
                            @endif
                        @endforeach
                        </div>
                </div>
            </div>
        </div>

        <div class="fes">
            <div class="small-container">
                <h2 class="title">Hotels in Fes</h2>
                <div class="row">
                <div class="swiper-slide">
                        @php
                            $fesCount = 0;
                        @endphp
                        @foreach($hotels as $hotel)
                            @if($hotel->city_name === 'Fes' && $fesCount < 5)
                                
                                    <div class="col-4">
                                        <img src="{{ asset($hotel->image) }}" alt="Hotel Image">
                                        <h2>{{ $hotel->name }}</h2>
                                        <p>{{ $hotel->city_name }}</p>
                                        <p>{{ $hotel->description }}</p>
                                    </div>
                                @php
                                    $fesCount++;
                                @endphp
                            @endif
                        @endforeach
                        </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
</div>

<div class="container10">
    <div class="">
        <div class="text">
            <p itemprop="text" class="text1">Le Maroc, le Portugal et l'Espagne sont trois pays dynamiques et passionnés de football. Une Coupe du monde de la FIFA dans ces pays peut enthousiasmer et inspirer le monde entier.</p>
            <p itemprop="text" class="text2">Luís Figo</p>
        </div>
    </div>
    <div class="image">
        <img src="{{ asset('images/luis-figo.webp') }}" alt="" loading="lazy">
    </div>
</div>
<div class="container101" style="margin-top :90px;">
    <div class="">
        <div class="text">
            <p itemprop="text" class="text1">Grâce à la collaboration de trois pays différents, cette Coupe du monde peut montrer que le football a le pouvoir de rassembler les gens.</p>
            <p itemprop="text" class="text2">Andress Iniesta</p>
        </div>
    </div>
    <div class="image">
        <img src="{{ asset('images/iniesta.png') }}" alt="" loading="lazy">
    </div>
</div>
<div class="container102" style="margin-top :90px;">
    <div class="">
        <div class="text">
            <p itemprop="text" class="text1">Je connais de première main la passion du football dans ces trois pays. L'ambiance dans les stades, dans les villes et partout ailleurs sera incroyable.</p>
            <p itemprop="text" class="text2">Noureddine Naybet</p>
        </div>
    </div>
    <div class="image">
        <img src="{{ asset('images/nibt.png') }}" alt="">
    </div>
</div>


<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var tangerSwiper = new Swiper('.tanger-swiper', {
            slidesPerView: 1,
            spaceBetween: 10,
            loop: true,
            pagination: {
                el: '.tanger-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.tanger-next',
                prevEl: '.tanger-prev',
            },
        });

        var casaSwiper = new Swiper('.casa-swiper', {
            slidesPerView: 1,
            spaceBetween: 10,
            loop: true,
            pagination: {
                el: '.casa-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.casa-next',
                prevEl: '.casa-prev',
            },
        });

        var fesSwiper = new Swiper('.fes-swiper', {
            slidesPerView: 1,
            spaceBetween: 10,
            loop: true,
            pagination: {
                el: '.fes-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.fes-next',
                prevEl: '.fes-prev',
            },
        });
    });
</script>
@endsection
