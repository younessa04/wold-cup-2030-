@extends('layouts.app')

@section('content')
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <script type="module" src="https://ajax.googleapis.com/ajax/libs/model-viewer/3.0.1/model-viewer.min.js"></script>
    <link rel="stylesheet" href="styles.css">
    <title>About Us</title>
    <style>
        @import url("https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css");

        .ul {
            display: flex;
            gap: 20px;
            justify-content: center;
            align-items: center;
        }

        .li {
            list-style: none;
            --color: #ff0050;
        }

        .a {
            display: flex;
            width: 75px;
            height: 75px;
            background: #18191f;
            border-radius: 15px;
            box-shadow: -2px -2px 3px #ffffff0d,
                        5px 5px 7px #00000033;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all .2s ease-in-out;
        }

        .fab {
            font-size: 44px;
            color: #555;
        }

        .a:hover .fab {
            color: var(--color);
            text-shadow: 0 0 30px var(--color);
        }
        .li:nth-child(1) {
            --color: #1c7dd5;
        }

        .li:nth-child(2) {
            --color: #1c7dd5;
        }

        .li:nth-child(3) {
            --color: #d43256;
        }

        .li:nth-child(4) {
            --color: #4cd137;
        }

        body {
            font-family: Arial, sans-serif;
            margin-top: 15%;
            padding: 0;
            background-color: #f2f2f2;
            background-image: url('{{ asset("images/cupworld.jpeg") }}');
            background-size: 100% auto;
            background-repeat: no-repeat;
            background-position: center;
        }

        .container1 {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 90vh;
        }

        model-viewer {
            height: 500px;
            width: 500px;
            border: 2px solid black;
            border-radius: 20px;
        }

        .containerrr {
            max-width: 75%;
            margin: 50px auto;
            border: solid 2px black;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: rgba(128, 128, 128, 0.5);
            backdrop-filter: blur(5px);
        }

        .logoo {
            text-align: center;
            margin-bottom: 20px;
        }

        .logoo img {
            width: 200px;
            height: auto;
        }

        .logo-3d {
            transform: rotateY(20deg);
            border-top-right-radius: 10px;
            border-bottom-left-radius: 10px;
        }

        .info h2 {
            color: #333;
            font-size: 24px;
        }

        .info p {
            color: #fff;
            font-size: 16px;
            line-height: 1.5;
        }

        .social-links {
            text-align: center;
            margin-top: 20px;
        }

        .social-links a {
            margin-right: 10px;
        }

        .social-links img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid #333;
            transition: transform 0.3s ease;
        }

        .social-links img:hover {
            transform: scale(1.1);
        }
    </style>
</head>
<body>
    <div class="containerrr">
        <div class="logoo">
            <img src="{{ asset('./images/logo.png') }}" alt="Company Logo" class="logo-3d">
        </div>
        <div class="info">
            <h1>About Us</h1>
            <p>Bienvenue sur notre site dédié à la conception et à la réalisation de la plateforme officielle d'achat de tickets des matchs et des hôtels pour le Mondial 2030 au Maroc. Notre mission est de fournir aux fans de football du monde entier un accès simple, sécurisé et rapide aux billets pour les matchs de ce prestigieux événement sportif, et aussi les guider pour explorer les villes hôtes du Mondial.</p>
            <h2>Notre Vision</h2>
            <p>Nous croyons que le Mondial 2030 sera un moment inoubliable pour le Maroc, unissant les passionnés de football à travers le globe. Pour assurer une expérience optimale à chaque supporter, nous nous engageons à développer une plateforme innovante, conviviale et fiable.</p>
        </div>
        <div class="container1">
            <model-viewer
                src="{{ asset('./images/world_cup_trophy.glb') }}"
                camera-controls
                autoplay>
            </model-viewer>
        </div>
        <div class="info">
            <p>Follow us on social media:</p>
            <ul class="ul">
                <li class="li"><a class="a" href="https://www.linkedin.com/"><i class="fab fa-linkedin"></i></a></li>
                <li class="li"><a class="a" href="#"><i class="fab fa-twitter"></i></a></li>
                <li class="li"><a class="a" href="https://www.instagram.com/saoud6594?igsh=czdmZzhsenY5dTNq"><i class="fab fa-instagram"></i></a></li>
                <li class="li"><a class="a" href="#"><i class="fab fa-whatsapp"></i></a></li>
            </ul>
        </div>
    </div>
</body>
@endsection
