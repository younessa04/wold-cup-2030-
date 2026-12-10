<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceuil</title>
    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" crossorigin="anonymous" />
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <style>
        .logouut{
  display: flex;
  align-items: center;
  justify-content: flex-start;
  width: 50px;
  height: 50px;
  border: none;
  border-radius: 50%;
  cursor: pointer;
  position: relative;
  overflow: hidden;
  transition-duration: 0.4s;
  box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
  background: linear-gradient(to right, #3498db, #e74c3c);
}

.sign {
  width: 100%;
  transition-duration: 0.4s;
  display: flex;
  align-items: center;
  justify-content: center;
}

.sign svg {
  width: 17px;
}

.sign svg path {
  fill: white;
}

.textt {
  position: absolute;
  right: 0%;
  width: 0%;
  opacity: 0;
  color: #ecf0f1;
  font-size: 1.2em;
  font-weight: 600;
  transition-duration: 0.4s;
}

.logouut:hover {
  width: 150px;
  border-radius: 20px;
  transition-duration: 0.4s;
  background: linear-gradient(to right, #3498db, #e74c3c);
}

.logouut:hover .sign {
  width: 30%;
  transition-duration: 0.4s;
  padding-left: 12px;
}

.logouut:hover .textt {
  opacity: 1;
  width: 70%;
  transition-duration: 0.4s;
  padding-right: 10px;
}

.logouut:active {
  transform: translate(2px, 2px);
  box-shadow: 0 0 0 rgba(0, 0, 0, 0.2);
}

    </style>
</head>
<body>
    <div class="navbar" id="navbar">
        <div class="logo" >
            <a href="{{ url('/') }}"><img src="{{ asset('images/logo.png') }}"  ></a>
        </div>
        <nav>
            <ul>
                <li><a href="{{ route('bbooking') }}">Booking</a></li>
                <li><a href="{{ route('Explorer') }}"><i class="fa fa-search"></i> Explorer</a></li>
                <li><a href="{{ route('Contact') }}"><i class="fa fa-envelope"></i> Contact</a></li>
                <li><a href="{{ route('About') }}"><i class="fa fa-info-circle"></i> About Us</a></li>
                @if(auth()->check() && auth()->user()->role === 'admin')
                    <li><a href="{{ route('Gerer') }}">Gerer</a></li>
                    <li><a href="{{ route('Gerermatch') }}" class="{{ Request::routeIs('Gerermatch') ? 'active' : '' }}">Gerer Matches</a></li>
                @endif
                <li class="language-dropdown">
                    <div onclick="toggleLanguageDropdown()" class="language-trigger">
                        <img src="{{ asset('images/language.png') }}" width="30px" height="30px" alt="">
                    </div>
                    <ul class="language-options" id="languageDropdown">
                        <li><a href="#" onclick="changeLanguage('en')">English</a></li>
                        <li><a href="#" onclick="changeLanguage('fr')">French</a></li>
                        <li><a href="#" onclick="changeLanguage('es')">Spanish</a></li>
                        <li><a href="#" onclick="changeLanguage('ru')">Russian</a></li>
                        <li><a href="#" onclick="changeLanguage('ar')">Arabic</a></li>
                    </ul>
                </li>
                <li class="logout">
                    <a href="#" onclick="toggleLoginRegister()">
                        <img src="{{ asset('images/user.png') }}" width="30px" height="30px" id="userImage">
                    </a>
                </li>
            </ul>
        </nav>
    </div>

    <div id="loginRegisterBox" class="log" style="display:none; z-index: 1;">
        @auth
            <form id="logoutForm" action="{{ route('logout') }}" method="POST">
                @csrf
                <button onclick="document.getElementById('logoutForm').submit()" class="logouut">
                    <div class="sign">
                        <svg viewBox="0 0 512 512">
                        <path
                            d="M377.9 105.9L500.7 228.7c7.2 7.2 11.3 17.1 11.3 27.3s-4.1 20.1-11.3 27.3L377.9 406.1c-6.4 6.4-15 9.9-24 9.9c-18.7 0-33.9-15.2-33.9-33.9l0-62.1-128 0c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l128 0 0-62.1c0-18.7 15.2-33.9 33.9-33.9c9 0 17.6 3.6 24 9.9zM160 96L96 96c-17.7 0-32 14.3-32 32l0 256c0 17.7 14.3 32 32 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0c-53 0-96-43-96-96L0 128C0 75 43 32 96 32l64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32z"
                        ></path>
                        </svg>
                    </div>

                    <div class="textt">Logout</div>
                    </button>
            </form>
        @else
            <a href="{{ route('login') }}" id="loginOption">Login</a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" id="registerOption">Register</a>
            @endif
        @endauth
    </div>

    <main class="py-4">
        @yield('content')
    </main>

    <div class="footer" style="margin-top: 500px;">
        <div class="container">
            <div class="row">
                <div class="footer-col-1">
                    <h3>Download Our App</h3>
                    <p>Download App for Android and IOS mobile phone</p>
                    <div class="app-logo">
                        <img src="{{asset('images/app.png')}}">
                        <img src="{{asset('images/play.png')}}">
                    </div>
                </div>
                <div class="footer-col-2">
                    <img src="{{ asset('images/logo.png') }}" style="border-radius: 10px; border: 2px solid;">
                </div>
                <div class="footer-col-3">
                    <h3>Useful Links</h3>
                    <ul>
                        <li>Coupons</li>
                        <li>Blog Post</li>
                        <li>Return Policy</li>
                        <li>Join Affiliate</li>
                    </ul>
                </div>
                <div class="footer-col-4">
                    <h3>Follow us</h3>
                    <ul>
                        <li><i class="fa fa-facebook"></i> Facebook</li>
                        <li><i class="fa fa-instagram"></i> Instagram</li>
                        <li><i class="fa fa-whatsapp"></i> WhatsApp</li>
                        <li><i class="fa fa-twitter"></i> Twitter</ul>
                    </ul>
                </div>
            </div>
            <hr>
            <p class="copyright">Copyright 2024</p>
        </div>
    </div>

    <script>
        function toggleLanguageDropdown() {
            var dropdown = document.getElementById("languageDropdown");
            dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
        }

        var hasLoggedInBefore = localStorage.getItem("hasLoggedInBefore");
        if (!hasLoggedInBefore) {
            var loginRegisterBox = document.getElementById("loginRegisterBox");
            loginRegisterBox.style.display = "block";
        }

        function toggleLoginRegister() {
            var loginRegisterBox = document.getElementById("loginRegisterBox");
            loginRegisterBox.style.display = loginRegisterBox.style.display === "block" ? "none" : "block";
            localStorage.setItem("hasLoggedInBefore", true);
        }

        function changeLanguage(locale) {
            $.ajax({
                url: '/change-language/' + locale,
                type: 'POST',
                success: function (data) {
                    location.reload();
                },
                error: function (error) {
                    console.log(error);
                }
            });
        }

        let lastScrollTop = 0;
        const navbar = document.getElementById('navbar');

        window.addEventListener('scroll', function() {
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            if (scrollTop > lastScrollTop) {
                // Downscroll
                navbar.style.top = '-100px';
            } else {
                // Upscroll
                navbar.style.top = '0';
            }
            lastScrollTop = scrollTop;
        });
    </script>
</body>
</html>
