@extends('layouts.app')

@section('content')

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link rel="stylesheet" href="{{ asset('css/style4.css') }}">
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Get the form element
            var form = document.querySelector('form');

            // Add a click event listener to the "CANCEL" button
            form.querySelector('.app-form-button[type="butto"]').addEventListener('click', function (event) {
                // Loop through each form input and clear its value
                form.querySelectorAll('.app-form-control').forEach(function (input) {
                    input.value = '';
                });
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            // Check if there is a success message in the session
            var successMessage = "{{ session('success') }}";
            
            if (successMessage) {
                // Display the success message using JavaScript
                alert(successMessage);
            }
        });
    </script>
</head>

<body >
    <div class="background">
        <div class="container">
            <div class="screen">
                <div class="screen-header">
                    <div class="screen-header-left">
                        <div class="screen-header-button close"></div>
                        <div class="screen-header-button maximize"></div>
                        <div class="screen-header-button minimize"></div>
                    </div>
                    <div class="screen-header-right">
                        <div class="screen-header-ellipsis"></div>
                        <div class="screen-header-ellipsis"></div>
                        <div class="screen-header-ellipsis"></div>
                    </div>
                </div>
                <div class="screen-body" style="margin-top:90px;">
                    <div class="screen-body-item left">
                        <div class="app-title">
                            <span>CONTACT</span>
                            <span>US</span>
                        </div>
                        <div class="app-contact">CONTACT INFO : +212636797879</div>
                    </div>
                    <div class="screen-body-item">
                        <div class="app-form">
                            <form method="post" action="{{ route('contact.store') }}">
                                @csrf
                                <div class="app-form-group">
                                    <input class="app-form-control" name="name" placeholder="NAME" required >
                                </div>
                                <div class="app-form-group">
                                    <input class="app-form-control" name="email" placeholder="EMAIL" required>
                                </div>
                                <div class="app-form-group message">
                                    <input class="app-form-control" name="message" placeholder="MESSAGE" required>
                                </div>
                                <div class="app-form-group buttons">
                                    <button type="butto" class="app-form-button">CANCEL</button>
                                    <button type="submit" class="app-form-button">SEND</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

@endsection
