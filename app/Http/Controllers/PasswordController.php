<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    public function showChangeForm()
    {
        $username = Auth::user() ? Auth::user()->name : '';
        return view('auth.change_password', compact('username'));
    }

    public function update(Request $request)
    {

        $request->validate([
            'old_password' => 'required',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                function ($attribute, $value, $fail) use ($request) {
                    if (Hash::check($value, Auth::user()->password)) {
                        $fail('The new password must be different from the old password.');
                    }
                },
            ],
        ]);

        $user = Auth::user();
        if (!Hash::check($request->old_password, $user->password)) {
            
            return back()->withErrors(['old_password' => 'The old password is incorrect.']);
        }

        $user->password = Hash::make($request->password);
        $user->first_login = false;
        $user->save();

        Auth::login($user); // Re-authenticate user after password change
        return redirect()->route('dashboard')->with('status', 'Password changed successfully!');
    }
}
