<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;

use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index()
    {
        // Check if the user is authenticated
        if (Auth::check()) {
            // User is authenticated, redirect to some authenticated page or return a response
            // For example, redirect to the home page
            return redirect()->route('home');
        } else {
            // User is not authenticated, redirect to the login page
            return redirect()->route('login');
        }
    }
    protected function create(array $data)
        {
            return User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => 'user', // Set the role as 'user' for regular users
            ]);
        }



        public function destroy($id)
        {
            $user = User::find($id);
        
            
            $user->delete();
        
            return redirect()->route('gererUser')->with('success', 'User deleted successfully');
        }
        

    public function gererUser()
    {
        // You can add any necessary logic here to fetch users or perform other operations
        $users = User::all(); // Example: Fetch all users
        
        // Pass the users data to the view
        return view('gereruser', ['users' => $users]);
    }
    public function setAdmin($id)
    {
        $user = User::findOrFail($id);
        $user->role = 'admin';
        $user->save();

        return redirect()->back()->with('success', 'User role updated to admin successfully.');
    }
}
