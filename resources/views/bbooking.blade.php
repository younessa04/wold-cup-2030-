@extends('layouts.app')

@section('content')
<head>
<link rel="stylesheet" href="stule">

<style>

    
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

.image-container {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 20px;
    }

    .image-container img {
        max-width: 100%;
        height: auto;
        width: 450px; /* Adjust the width as needed */
        height: 450px;
        border-radius: 30%; /* Adjust the height as needed */
    }
    .image-containerr {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 20px;
    }

    .image-containerr img {
        max-width: 100%;
        height: auto;
        width: 500px; /* Adjust the width as needed */
        height: 400px;
         /* Adjust the height as needed */
    }
</style>
</head>

<div class="container2">
    <div class="event">
        <h3>Samedi-dimanche 8-9 juin 2030</h3>
        <p>Cérémonie de célébration du centenaire et premiers matches</p>
        <div class="image-containerr">
            <img src="{{ asset('images/URU-ARG-PAR_2030.png') }}" alt="Event 2">
        </div>
        <a href="{{ route('reserve1') }}" class="button">Réserver pour les matches d'ouverture</a>
    </div>

    <div class="event">
        <h3>Jeudi-vendredi 13-14 juin 2030</h3>
        <p>Cérémonie et match(es) d’ouverture de la Coupe du Monde 2030</p>
        <div class="image-containerr">
            <img src="{{ asset('images/msp.jpeg') }}" alt="Event 2">
        </div>
        <a href="{{ route('reserve2')}}" class="button">Réserver pour le match d'ouverture</a>
    </div>

    <div class="event">
        <h3>Samedi-dimanche 15-16 juin 2030</h3>
        <p>Les matches des autres équipes des groupes </p>
        <div class="image-container">
            <img src="{{ asset('images/13.jpeg') }}" alt="Event 3">
        </div>
        <a href="{{ route('reserve3')}}" class="button">Réserver pour les autres matches</a>
    </div>

    <div class="event">
        <h3>Samedi-dimanche 30 juin 2030</h3>
        <p>Les matches de ( Round of 16)' </p>
        <div class="image-container">
            <img src="{{ asset('images/12.jpeg') }}" alt="Event 3">
        </div>
        <a href="{{ route('round16') }}" class="button">Réserver pour les matches de Round 16 </a>
    </div>


    <div class="event">
        <h3>Samedi-dimanche 30 juin 2030</h3>
        <p>Les matches de ( Quarts Finale)' </p>
        <div class="image-container">
            <img src="{{ asset('images/11.jpeg') }}" alt="Event 3">
        </div>
        <a href="{{ route('quartsfinale') }}" class="button">Réserver pour les matches de Quarts Finale </a>
    </div>


    <div class="event">
        <h3>Samedi-dimanche 30 juin 2030</h3>
        <p>Les matches de ( Semi Finale)' </p>
        <div class="image-container">
            <img src="{{ asset('images/14.jpeg') }}" alt="Event 3">
        </div>
        <a href="{{ route('semifinal') }}" class="button">Réserver pour les matches de Semi Finale </a>
    </div>



    <div class="event">
        <h3>Samedi-dimanche 30 juin 2030</h3>
        <p>Les matches de (Finale)' </p>
        <div class="image-container">
            <img src="{{ asset('images/les autre equipes.jpeg') }}" alt="Event 3">
        </div>
        <a href="{{ route('final') }}" class="button">Réserver pour les matches de  Finale </a>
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
    // Function to scroll back to the top
    function backToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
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
</script>

@endsection
