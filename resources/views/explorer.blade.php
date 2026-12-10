@extends('layouts.app')

@section('content')
<head>
<link rel="stylesheet" href="{{ asset('css/style3.css') }}">

<link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />

<style>
    /* Add custom styles for swiper-slide */
    

    /* Adjust card width if needed */
    .roww {
        width: 100%; /* Set the width to 100% to fill the slide */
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

.btnloc {
  width: 10em;
  position: relative;
  height: 3.5em;
  border: 3px ridge #149CEA;
  outline: none;
  background-color: transparent;
  color: white;
  transition: 1s;
  border-radius: 0.3em;
  font-size: 16px;
  font-weight: bold;
  cursor: pointer;
}

.btnloc::after {
  content: "";
  position: absolute;
  top: -10px;
  left: 3%;
  width: 95%;
  height: 40%;
  
  transition: 0.5s;
  transform-origin: center;
}

.btnloc::before {
  content: "";
  transform-origin: center;
  position: absolute;
  top: 80%;
  left: 3%;
  width: 95%;
  height: 40%;
  
  transition: 0.5s;
}

.btnloc:hover::before, button:hover::after {
  transform: scale(0)
}

.btnloc:hover {
  box-shadow: inset 0px 0px 25px #1479EA;
}
</style>
</head>
<body>
  

<div class="container2">


      <div class="bg">
          <img src="{{ asset('./images/explore.webp')}}" class="image">
        </div>
      <div id="swiper-container" class="swiper-container">
          <!-- Additional required wrapper -->
          <div class="swiper-wrapper">
              <!-- Slide 1 - Agadir City -->
              




              
        

                  
                    <div class="roww">
                        <div class='main'>
                          <img class='tokenImage' src="{{ asset('./images/Agadir.jpg') }}" alt="NFT" />
                          <h2>Agadir City</h2>
                          <p class='description'>Agadir, a city in Morocco, is a popular tourist destination known for its beautiful beaches, pleasant climate, and rich cultural heritage</p>
                          <div class='tokenInfo'>
                          <div class="price">
                            
                            <!-- Add a link to the map with the appropriate URL -->
                            <button class="btnloc">
    
                      <a href="{{ route('map.city', ['city' => 'Agadir']) }}" style="color:aliceblue; text-decoration: none;">Locate on Map</a></button>
                            </div>

                            <div class="duration">
                              <ins>◷</ins>
                            </div>
                          </div>
                          <hr />
                          <div class='creator'>
                            <div class='wrapper'>
                              <img src="https://images.unsplash.com/photo-1620121692029-d088224ddc74?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1932&q=80" alt="Creator" />
                            </div>
                            <p><ins>Creation of</ins> YOU&Yas</p>
                          </div>
                        </div>
                    </div>
                  
                  </div>

                  <div class="swiper-slide">
                  <div class="roww">
                    <div class='main'>
                      <img class='tokenImage' src="{{ asset('./images/Rabat.jpeg') }}" alt="NFT" />
                      <h2>Rabat City</h2>
                      <p class='description'>Rabat, the capital city of Morocco, is known for its historic sites, governmental buildings, and cultural attractions.</p>
                      <div class='tokenInfo'>
                      <div class="price">
                       
                        <!-- Add a link to the map with the appropriate URL -->
                        <button class="btnloc"><a href="{{ route('map.city', ['city' => 'Rabat']) }}" style="color:aliceblue;text-decoration: none;" class="locate1">Locate on Map</a></button>
                        </div>

                        <div class="duration">
                          <ins>◷</ins>
                        </div>
                      </div>
                      <hr />
                      <div class='creator'>
                        <div class='wrapper'>
                          <img src="https://images.unsplash.com/photo-1620121692029-d088224ddc74?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1932&q=80" alt="Creator" />
                        </div>
                        <p><ins>Creation of</ins> YOU&Yas</p>
                      </div>
                    </div>
                  </div>
                  </div>
                  <div class="swiper-slide">
                  <div class="roww">
                    <div class='main'>
                      <img class='tokenImage' src="{{ asset('./images/FES.jpeg') }}" alt="NFT" />
                      <h2>Fes City</h2>
                      <p class='description'>Fes, often referred to as the "Spiritual Heart" of Morocco, is renowned for its ancient medina, vibrant souks, and historic madrasas. Explore the intricate maze-like streets and immerse yourself in the rich cultural heritage.</p>
                      <div class='tokenInfo'>
                      <div class="price">
                        
                        <!-- Add a link to the map with the appropriate URL -->
                        <button class="btnloc"><a href="{{ route('map.city', ['city' => 'Fes']) }}" style="color:aliceblue;text-decoration: none;" class="locate1">Locate on Map</a></button>
                        </div>

                        <div class="duration">
                          <ins>◷</ins>
                        </div>
                      </div>
                      <hr />
                      <div class='creator'>
                        <div class='wrapper'>
                          <img src="https://images.unsplash.com/photo-1620121692029-d088224ddc74?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1932&q=80" alt="Creator" />
                        </div>
                        <p><ins>Creation of</ins> YOU&Yas</p>
                      </div>
                    </div>
                  </div>
                  </div>

                  <div class="swiper-slide">
                  <div class="roww">
                    <div class='main'>
                      <img class='tokenImage' src="{{ asset('./images/Tanger.jpg') }}" alt="NFT" />
                      <h2>Tanger City</h2>
                      <p class='description'>Tanger, a city at the crossroads of Africa and Europe, boasts a unique blend of cultures. Discover the historic Kasbah, enjoy the picturesque views of the Strait of Gibraltar, and indulge in the lively atmosphere of this cosmopolitan city.</p>
                      <div class='tokenInfo'>
                      <div class="price">
                        
                        <!-- Add a link to the map with the appropriate URL -->
                        <button class="btnloc"><a href="{{ route('map.city', ['city' => 'Tanger']) }}" style="color:aliceblue;text-decoration: none;" class="locate1">Locate on Map</a></button>
                        </div>

                        <div class="duration">
                          <ins>◷</ins>
                        </div>
                      </div>
                      <hr />
                      <div class='creator'>
                        <div class='wrapper'>
                          <img src="https://images.unsplash.com/photo-1620121692029-d088224ddc74?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1932&q=80" alt="Creator" />
                        </div>
                        <p><ins>Creation of</ins> YOU&Yas</p>
                      </div>
                    </div>
                  </div>
                  </div>
                  <div class="swiper-slide">
                  <div class="roww">
                    <div class='main'>
                      <img class='tokenImage' src="{{ asset('./images/marrakech.jpg') }}" alt="NFT" />
                      <h2>Marrakech City</h2>
                      <p class='description'>Marrakech, the "Red City," captivates visitors with its vibrant markets, stunning palaces, and lively Jemaa el-Fna square. Immerse yourself in the enchanting atmosphere, explore the historic medina, and witness the cultural richness of Marrakech.</p>
                      <div class='tokenInfo'>
                      <div class="price">
                        
                        <!-- Add a link to the map with the appropriate URL -->
                        <button class="btnloc"><a href="{{ route('map.city', ['city' => 'Marrakech']) }}" style="color:aliceblue;text-decoration: none;"  class="locate1">Locate on Map</a></button>
                        </div>

                        <div class="duration">
                          <ins>◷</ins>
                        </div>
                      </div>
                      <hr />
                      <div class='creator'>
                        <div class='wrapper'>
                          <img src="https://images.unsplash.com/photo-1620121692029-d088224ddc74?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1932&q=80" alt="Creator" />
                        </div>
                        <p><ins>Creation of</ins> YOU&Yas</p>
                      </div>
                    </div>
                  </div>


                  <div class="roww">
                    <div class='main'>
                      <img class='tokenImage' src="{{ asset('./images/Casa.jpeg') }}" alt="NFT" />
                      <h2>Casa Blanca City</h2>
                      <p class='description'>Casa Blanca, a vibrant city in Morocco, is known for its modern architecture, bustling markets, and historical landmarks.</p>
                      <div class='tokenInfo'>
                      <div class="price">
                        
                        <!-- Add a link to the map with the appropriate URL -->
                        <button class="btnloc"><a href="{{ route('map.city', ['city' => 'Casa']) }}" style="color:aliceblue;text-decoration: none;" class="locate1">Locate on Map</a></button>
                        </div>

                        <div class="duration">
                          <ins>◷</ins>
                        </div>
                      </div>
                      <hr />
                      <div class='creator'>
                        <div class='wrapper'>
                          <img src="https://images.unsplash.com/photo-1620121692029-d088224ddc74?ixlib=rb-1.2.1&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=1932&q=80" alt="Creator" />
                        </div>
                        <p><ins>Creation of</ins> YOU&Yas</p>
                      </div>
                    </div>
                  </div>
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



<script src="https://unpkg.com/swiper/swiper-bundle.min.js"></script>
<script>
    var swiper = new Swiper('#swiper-container', {
        slidesPerView: 1,
        
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
     
    });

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

</body>







@endsection
