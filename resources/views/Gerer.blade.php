@extends('layouts.app')

@section('content')


<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        
        .container {
            text-align: center;
            border: 1px solid #000; /* Adjust border styles as needed */
            padding: 20px; /* Adjust padding as needed */
            margin-top: 200px;
        }

        .button {
            margin-left: 30px;
            margin-right: 30px;
            -webkit-appearance: none;
            appearance: none;
            position: relative;
            border-width: 0;
            padding: 0 8px 12px;
            min-width: 10em;
            box-sizing: border-box;
            background: transparent;
            font: inherit;
            cursor: pointer;
        }

        .button-top {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 0;
            padding: 8px 16px;
            transform: translateY(0);
            text-align: center;
            color: #fff;
            text-shadow: 0 -1px rgba(0, 0, 0, .25);
            transition-property: transform;
            transition-duration: .2s;
            -webkit-user-select: none;
            user-select: none;
        }

        .button:active .button-top {
            transform: translateY(6px);
        }

        .button-top::after {
            content: '';
            position: absolute;
            z-index: -1;
            border-radius: 4px;
            width: 100%;
            height: 100%;
            box-sizing: content-box;
            background-image: radial-gradient(#cd3f64, #9d36556);
            text-align: center;
            color: #fff;
            box-shadow: inset 0 0 0px 1px rgba(255, 255, 255, .2), 0 1px 2px 1px rgba(255, 255, 255, .2);
            transition-property: border-radius, padding, width, transform;
            transition-duration: .2s;
        }

        .button:active .button-top::after {
            border-radius: 6px;
            padding: 0 2px;
        }

        .button-bottom {
            position: absolute;
            z-index: -1;
            bottom: 4px;
            left: 4px;
            border-radius: 8px / 16px 16px 8px 8px;
            padding-top: 6px;
            width: calc(100% - 8px);
            height: calc(100% - 10px);
            box-sizing: content-box;
            background-color: #803;
            background-image: radial-gradient(4px 8px at 4px calc(100% - 8px), rgba(255, 255, 255, .25), transparent), radial-gradient(4px 8px at calc(100% - 4px) calc(100% - 8px), rgba(255, 255, 255, .25), transparent), radial-gradient(16px at -4px 0, white, transparent), radial-gradient(16px at calc(100% + 4px) 0, white, transparent);
            box-shadow: 0px 2px 3px 0px rgba(0, 0, 0, 0.5), inset 0 -1px 3px 3px rgba(0, 0, 0, .4);
            transition-property: border-radius, padding-top;
            transition-duration: .2s;
        }

        .button:active .button-bottom {
            border-radius: 10px 10px 8px 8px / 8px;
            padding-top: 0;
        }

        .button-base {
            position: absolute;
            z-index: -2;
            top: 4px;
            left: 0;
            border-radius: 12px;
            width: 100%;
            height: calc(100% - 4px);
            background-color: rgba(0, 0, 0, .15);
            box-shadow: 0 1px 1px 0 rgba(255, 255, 255, .75), inset 0 2px 2px rgba(0, 0, 0, .25);
        }

        a {
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">
    <button type="button" class="button" onclick="window.location.href='{{ route('hotel') }}'"> 
        <div class="button-top">Add Hotel</div>
        <div class="button-bottom"></div>
        <div class="button-base"></div>
    </button>
    <button type="button" class="button" onclick="window.location.href='{{ route('deleteHotel') }}'"> 
        <div class="button-top">Delete Hotel</div>
        <div class="button-bottom"></div>
        <div class="button-base"></div>
    </button>
    <button type="button" class="button" onclick="window.location.href='{{ route('modifyHotel') }}'"> 
        <div class="button-top">Modify Hotel</div>
        <div class="button-bottom"></div>
        <div class="button-base"></div>
    </button>
</div>

<div class="container">
    <button type="button" class="button" onclick="window.location.href='{{ route('gererUser') }}'"> 
        <div class="button-top">Gestion d'utilisateur</div>
        <div class="button-bottom"></div>
        <div class="button-base"></div>
    </button>
</div>

</body>

@endsection
