<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HotelController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ExplorerController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\GererController;
use App\Http\Controllers\MapController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Reserve1Controller;
use App\Http\Controllers\Reserve2Controller;
use App\Http\Controllers\Reserve3Controller;
use App\Http\Controllers\AddmatchesController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GerermatchController;
use App\Http\Controllers\UpdatematchesController;
use App\Http\Controllers\DeletematchesController;
use App\Http\Controllers\Round16Controller;
use App\Http\Controllers\QuartsfinaleController;
use App\Http\Controllers\SemiFinalController;
use App\Http\Controllers\FinalController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\GetTicketsController;
use App\Http\Controllers\TicketController;

// Existing routes
Route::get('/explorer', [ExplorerController::class, 'index'])->name('Explorer');
Route::get('/contact', [ContactController::class, 'index'])->name('Contact');
Route::get('/about', [AboutController::class, 'index'])->name('About');
Route::get('/user', [UserController::class, 'index'])->name('user');
Route::get('/Gerer', [GererController::class, 'index'])->name('Gerer');

// New routes to be added
Route::get('/reserve1', [GameController::class, 'showMatches'])->name('reserve1');
Route::get('/reserve2', [Reserve2Controller::class, 'index'])->name('reserve2');
Route::get('/reserve3', [Reserve3Controller::class, 'index'])->name('reserve3');
Route::get('/round16', [Round16Controller::class, 'showRoundOf16Matches'])->name('round16');
Route::get('/quartsfinale', [QuartsfinaleController::class, 'showQuartsfinale'])->name('quartsfinale');
Route::get('/semifinal', [SemiFinalController::class, 'showSemiFinal'])->name('semifinal');
Route::get('/final', [FinalController::class, 'showFinal'])->name('final');
Route::get('/addmatches', [AddmatchesController::class, 'index'])->name('addmatches');
Route::get('/Gerermatch', [GerermatchController::class, 'index'])->name('Gerermatch');
Route::get('/updatematches1', [UpdatematchesController::class, 'index'])->name('updatematches');
Route::get('/deletematches', [DeletematchesController::class, 'index'])->name('deletematches');
Route::get('/reservationtickets', [GetTicketsController::class, 'showReservation'])->name('reservationtickets');
Route::post('/get-tickets', [GetTicketsController::class, 'getTickets'])->name('get-tickets');
Route::post('/confirm-reservation', [GetTicketsController::class, 'confirmReservation'])->name('confirm-reservation');
Route::get('/pay', [PaymentController::class, 'showPaymentForm'])->name('pay');
Route::post('/delete-match', [DeletematchesController::class ,'delete'])->name('delete.match');
Route::post('/matches', [GameController::class, 'store'])->name('matches.store');
Route::get('/matches/chooseMatch', [GameController::class,'chooseMatch'])->name('matches.chooseMatch');
Route::put('/matches/{match}', [GameController::class, 'update'])->name('matches.update');

// Other existing routes...
Route::get('/', function () {
    return view('welcome');
})->name('home');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::group(['middleware' => ['auth', 'checkRole:admin']], function () {
    // Your admin routes go here
});

// Routes already present in the original file
Route::get('/map/{city}', [App\Http\Controllers\MapController::class,'show'])->name('map.city');
Route::middleware(['admin'])->group(function () {
    Route::get('/admin/hotel-form', 'HotelController@showHotelForm');
    Route::post('/admin/hotel-form', 'HotelController@storeHotel');
});
Route::get('/hotel', [App\Http\Controllers\HotelController::class, 'showHotelForm'])->name('hotel');
Route::get('/hotels/{city}',[ HotelController::class,'getHotelsForCity']);
Route::get('/hotels/{city}',[ HotelController::class,'showHotels']);
Route::post('/contact/store', [ContactController::class, 'store'])->name('contact.store');
Route::post('/hotel/store', [HotelController::class, 'store'])->name('hotel.store');
Route::post('/change-language/{locale}', [LanguageController::class, 'changeLanguage'])->name('change.language');
Route::get('/delete-hotel',[HotelController::class, 'deleteHotel'])->name('deleteHotel');
Route::get('/modify-hotel', [HotelController::class,'modifyHotel'])->name('modifyHotel');
Route::delete('/delete-hotel/{id}', [HotelController::class,'destroy'])->name('destroyHotel');
Route::get('/get-hotels/{city}', [HotelController::class, 'getHotelsByCity'])->name('get-hotels');
Route::get('/edit-hotel/{id}', [HotelController::class,'edit'])->name('editHotel');
Route::put('/update-hotel/{id}', [HotelController::class, 'update'])->name('updateHotel');
Route::post('/hotel/booking/store', [HotelController::class, 'storre'])->name('hotel.booking.store');
Route::post('/set-visited', function () {
    session(['visited' => true]);
    return response()->json(['message' => 'Visited set']);
});
Route::get('/ticket/{id}', [TicketController::class ,'show'])->name('ticket.show');
Route::delete('/delete-user/{id}', [UserController::class, 'destroy'])->name('deleteUser');
Route::get('/gerer-user', [UserController::class, 'gererUser'])->name('gererUser');
Route::put('/set-admin/{id}', [UserController::class, 'setAdmin'])->name('setAdmin');
Route::get('/hotels', [HotelController::class, 'showHotels'])->name('hotels');
Route::get('/', [WelcomeController::class, 'index']);
Route::get('/auth/check', [LoginController::class, 'checkAuthentication'])->name('auth.check');
Route::get('/bbooking', [BookingController::class, 'index'])->name('bbooking');


Route::get('/pay', [PaymentController::class, 'showPaymentForm'])->name('pay');
Route::post('/pay', [PaymentController::class, 'handlePayment'])->name('handle-payment');

?>
