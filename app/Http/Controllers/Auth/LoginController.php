<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = RouteServiceProvider::HOME;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    // New method to check authentication status
   // New method to check authentication status
public function checkAuthentication(Request $request)
{
    // Check if the user is authenticated
    if ($request->user()) {
        // User is authenticated
        return response()->json(['isLoggedIn' => true]);
    } else {
        // User is not authenticated
        return response()->json(['isLoggedIn' => false]);
    }
}

protected function authenticated(Request $request, $user)
    {
        if ($request->session()->has('redirect_after_login')) {
            $request->session()->forget('redirect_after_login');
            if ($user->role === 'admin') {
                return redirect()->route('home')->with('error', 'Admins cannot book tickets.');
            }
            return redirect()->route('reservationtickets');
        }

        return redirect()->intended($this->redirectPath());
    }

}