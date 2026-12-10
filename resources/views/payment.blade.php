@extends('layouts.app')

@section('content')
<head>
    <link rel="stylesheet" href="{{ asset('css/payment.css') }}">
</head>
<div class="container2">
<h2 class="title">Payment for Your Reservation</h2>
<div class="reservation-details">
    <p><strong>Name:</strong> {{ $booking['name'] }}</p>
    <p><strong>Prénom:</strong> {{ $booking['prenom'] }}</p>
    <p><strong>Email:</strong> {{ $booking['email'] }}</p>
    <p><strong>Category:</strong> {{ $booking['category'] }}</p>
    <p><strong>Number of Tickets:</strong> {{ $booking['number_of_tickets'] }}</p>
    <p><strong>Price:</strong> {{ $booking['prix'] }}</p>
</div>
<div class="button-container">
    <button type="button" class="btn-primary" id="openModalBtn">Proceed to Payment</button>
    <button type="button" class="btn-primary" id="hideModalBtn" style="display: none;">Hide Payment Modal</button>
</div>


    <!-- Payment Modal -->
    <div id="paymentModal" class="modal" style="display: none;">
        <div class="containerp mt-5">
            <div class="title-container text-center mb-5">
                <h1 class="page-title">Informations de Paiement</h1>
            </div>
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="card p-3 text-center">
                        <div class="img-box mb-2">
                            <img src="https://www.freepnglogos.com/uploads/visa-logo-download-png-21.png" alt="Visa">
                        </div>
                        <div class="number fw-bold">**** **** **** 1060</div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card p-3 text-center">
                        <div class="img-box mb-2">
                            <img src="https://www.freepnglogos.com/uploads/mastercard-png/file-mastercard-logo-svg-wikimedia-commons-4.png" alt="MasterCard">
                        </div>
                        <div class="number fw-bold">**** **** **** 1060</div>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <div class="card p-3 text-center">
                        <div class="img-box mb-2">
                            <img src="https://www.freepnglogos.com/uploads/discover-png-logo/credit-cards-discover-png-logo-4.png" alt="Discover">
                        </div>
                        <div class="number fw-bold">**** **** **** 1060</div>
                    </div>
                </div>
            </div>
            <div class="rowp mt-4">
                <div class="col-12 mb-4">
                    <div class="card p-3 payment-methods">
                        <p class="mb-0 fw-bold h4">Payment Methods</p>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card p-3 mb-4">
                    <div class="card-body border p-0">
                        <p>
                            <a class="btn btn-primary w-100 h-100 d-flex align-items-center justify-content-between"
                               data-bs-toggle="collapse" href="#collapseExample1" role="button" aria-expanded="false"
                               aria-controls="collapseExample1" onclick="setPaymentMethod('PayPal')">
                                <span class="fw-bold">PayPal</span>
                                <span class="fab fa-cc-paypal"></span>
                            </a>
                        </p>
                        <div class="collapse p-3 pt-0" id="collapseExample1">
                            <div class="rowp">
                                <div class="col-12">
                                    <p class="mb-0"><span class="fw-bold">Product:</span> <span class="c-green">{{ $booking['category'] }}</span></p>
                                    <p class="mb-0"><span class="fw-bold">Price:</span> <span class="c-green">{{ $booking['prix'] }} MAD</span></p>
                                    <p class="mb-0">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Atque nihil neque quisquam aut repellendus, dicta vero? Animi dicta cupiditate, facilis provident quibusdam ab quis, iste harum ipsum hic, nemo qui!</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body border p-0">
                        <p>
                            <a class="btn btn-primary p-2 w-100 h-100 d-flex align-items-center justify-content-between"
                               data-bs-toggle="collapse" href="#collapseExample2" role="button" aria-expanded="true"
                               aria-controls="collapseExample2" onclick="setPaymentMethod('Credit Card')">
                                <span class="fw-bold">Credit Card</span>
                                <span>
                                    <span class="fab fa-cc-amex"></span>
                                    <span class="fab fa-cc-mastercard"></span>
                                    <span class="fab fa-cc-discover"></span>
                                </span>
                            </a>
                        </p>
                        <div class="collapse show p-3 pt-0" id="collapseExample2">
                            <div class="rowp">
                                <div class="col-lg-5 mb-lg-0 mb-3">
                                    <p class="mb-0"><span class="fw-bold">Product:</span> <span class="c-green">{{ $booking['category'] }}</span></p>
                                    <p class="mb-0"><span class="fw-bold">Price:</span> <span class="c-green">{{ $booking['prix'] }} MAD</span></p>
                                    <p class="mb-0">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Atque nihil neque quisquam aut repellendus, dicta vero? Animi dicta cupiditate, facilis provident quibusdam ab quis, iste harum ipsum hic, nemo qui!</p>
                                </div>
                                <div class="col-lg-7">
                                    <form method="POST" action="{{ route('handle-payment') }}" class="form">
                                        @csrf
                                        <input type="hidden" name="client_id" value="{{ Auth::id() }}">
                                        <input type="hidden" name="payment_method" id="payment_method" value="">
                                        <div class="rowp">
                                            <div class="col-12 mb-3">
                                                <div class="form__div">
                                                    <input type="text" class="form-control" placeholder=" " name="card_number" required>
                                                    <label for="" class="form__label">Card Number</label>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-3">
                                                <div class="form__div">
                                                    <input type="text" class="form-control" placeholder=" " name="card_expiry" required>
                                                    <label for="" class="form__label">MM / yy</label>
                                                </div>
                                            </div>
                                            <div class="col-6 mb-3">
                                                <div class="form__div">
                                                    <input type="password" class="form-control" placeholder=" " name="card_cvc" required>
                                                    <label for="" class="form__label">CVV Code</label>
                                                </div>
                                            </div>
                                            <div class="col-12 mb-3">
                                                <div class="form__div">
                                                    <input type="text" class="form-control" placeholder=" " name="card_name" required>
                                                    <label for="" class="form__label">Name on the Card</label>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <button type="submit" class="btn btn-primary w-100">Confirmer le Paiement</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const openModalBtn = document.getElementById('openModalBtn');
    const hideModalBtn = document.getElementById('hideModalBtn');
    const modal = document.getElementById('paymentModal');

    openModalBtn.addEventListener('click', function() {
        modal.style.display = 'block';
        openModalBtn.style.display = 'none';
        hideModalBtn.style.display = 'block';
    });

    hideModalBtn.addEventListener('click', function() {
        modal.style.display = 'none';
        hideModalBtn.style.display = 'none';
        openModalBtn.style.display = 'block';
    });

    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.style.display = 'none';
            hideModalBtn.style.display = 'none';
            openModalBtn.style.display = 'block';
        }
    });
});
</script>
@endsection