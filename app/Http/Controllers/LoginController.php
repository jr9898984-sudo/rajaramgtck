<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{



    public function index(){

        if(!Auth::guest())
        {
            return redirect()->intended('dashboard');
        }

       // $data['page']="dashboard";
        return view('frontend.master');

    }


    public function authenticate(Request $request)
    {
        // Validate the request
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Retrieve user by email
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            // User not found
            return back()->withErrors([
                'email' => 'The provided email address does not match our records.',
            ])->withInput();
        }

        // Check if password matches
        if (Hash::check($request->password, $user->password)) {
            // Password matches, log in the user
            Auth::login($user);
            session(['user_details' =>$user]);


            session(['user_details' => $user]);

            // Redirect to dashboard or desired page
            return redirect()->intended('dashboard'); // Change 'dashboard' to the route you want
        } else {
            // Invalid password
            return back()->withErrors([
                'password' => 'The provided password is incorrect.',
            ])->withInput();
        }
    }
}
