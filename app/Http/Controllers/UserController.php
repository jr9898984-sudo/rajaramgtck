<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Retrieve all active cities with their associated states using a join
        $data['page'] = "users.user_list";
        $data['users'] = User::all();
        return view('admin-main-view')->with($data);
    }
    public function create()
    {
        $data['page'] = "users.add_user";
        return view('admin-main-view')->with($data); // Pass data to the view
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|string|max:255|unique:users,email,' . $request->input('id') . ',id', // Ensure company type name is unique, ignoring current record if updating
        ]);
        if ($request->input('id')) {
            $user = User::findOrFail($request->input('id'));
            $user->update($request->all());

            return redirect()->route('user.index')->with('success', 'User Data updated successfully.');
        } else {
            User::create($request->all()); 
            return redirect()->route('user.index')->with('success', 'User created successfully.');
        }
    }
    public function show(string $id)
    {
        $data['page'] = "users.add_user"; 
        $data['edit'] = $id;

        // Retrieve the zone with active status
        $bloodgroup = User::where('id', $id)->first();

        if (!$bloodgroup) {
            return redirect()->route('user.index')->withErrors(['msg' => 'User not found.']);
        }

        $data['userData'] = $bloodgroup; // Pass the active zone data to the view
        return view('admin-main-view')->with($data);
    }
    public function destroy($id)
    {
        // Step 1: Find the user by ID
        $user = User::find($id);
        // Step 2: Check if the user exists
        if (!$user) {
            return redirect()->route('user.index')->withErrors(['msg' => 'User not found.']);
        }
        // Step 3: Delete the user
        $user->delete();
        // Step 4: Redirect with success message
        return redirect()->route('user.index')->with('success', 'User deleted successfully!');
    }
}
