<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
    
        // Retrieve user by email
        $user = User::where('email', $request->email)->first();
    
        if ($user && $user->password === $request->password) {
            // Password matches, login success


            return redirect('/dashboard')->with('success', 'Successfully Logged In.');
        } else {
            // Either user not found or password is incorrect
            return redirect()->back()->with('error', 'Invalid email or password.');
        }
    }
}
