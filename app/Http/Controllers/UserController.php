<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Tracker;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
class UserController extends Controller
{
    public function index()
    {
        // Retrieve all active cities with their associated states using a join
        $data['userDetails'] = session('user_details');
        $data['page'] = "users.user_list";
        $data['users'] = User::all()->where('is_active',1);
        return view('admin-main-view')->with($data);
    }
    public function create()
    {
        $data['userDetails'] = session('user_details');
        $data['page'] = "users.add_user";
        return view('admin-main-view')->with($data); // Pass data to the view
    }

    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|string|max:255', // Ensure company type name is unique, ignoring current record if updating
        ]);

        if ($request->input('id')) {
            // Update logic (unchanged)
            $user = User::findOrFail($request->input('id'));
            $user->update($request->all());

            // Log the update action in the Tracker model
            $user_id = $request->user_id;
            $action = 'UPDATED';
            $module = 'User';
            $details = [
                'message' => 'User updated',
                'user_name' => $user->name,
                'user_id' => $user->id,
                'updated_by' => $user_id,
                'timestamp' => now()->toString(),
            ];

            Tracker::create([
                'action' => $action,
                'model' => $module,
                'record_id' => $user->id,
                'user_id' => $user_id,
                'details' => json_encode($details),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            return redirect()->route('user.index')->with('success', 'User Role updated successfully.');
        } else {
            // Create a new user with random password and first_login true
            $randomPassword = Str::random(10);
            $userData = $request->all();
            $userData['password'] = Hash::make($randomPassword);
            $userData['first_login'] = true;
            $user = User::create($userData);

            // Send password to user email
            Mail::raw('Your account has been created. Your password is: ' . $randomPassword, function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Your Account Password');
            });

            // Log the add action in the Tracker model
            $insertedId = $user->id;
            $user_id = $request->user_id;
            $action = 'ADDED';
            $module = 'User';
            $details = [
                'message' => 'User added',
                'user_name' => $user->name,
                'user_id' => $insertedId,
                'added_by' => $user_id,
                'timestamp' => now()->toString(),
            ];

            Tracker::create([
                'action' => $action,
                'model' => $module,
                'record_id' => $insertedId,
                'user_id' => $user_id,
                'details' => json_encode($details),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            return redirect()->route('user.index')->with('success', 'User Role created successfully and password sent to email.');
        }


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
        $data['userDetails'] = session('user_details');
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
    // public function destroy($id)
    // {
    //     // Step 1: Find the user by ID
    //     $user = User::find($id);
    //     // Step 2: Check if the user exists
    //     if (!$user) {
    //         return redirect()->route('user.index')->withErrors(['msg' => 'User not found.']);
    //     }
    //     // Step 3: Delete the user
    //     $user->delete();
    //     // Step 4: Redirect with success message
    //     return redirect()->route('user.index')->with('success', 'User deleted successfully!');
    // }

    public function destroy(Request $request, string $id)
    {
        // Attempt to find the company by its ID and check if it is active
        $user = User::where('id', $id)->where('is_active', 1)->first();

        if ($user) {
            // Update the is_active status to 0 to deactivate the company
            $user->update(['is_active' => 0]);

            // Get necessary details for logging
            $user_id = $request->user()->id; // Get the user ID from the authenticated user
            $action = 'DELETED'; // Define the action
            $module = 'User'; // Define the module

            // Prepare details for logging
            $details = [
                'message' => 'User deactivated', // Change to deactivated for clarity
                'user_name' => $user->name,
                'user_id' => $user->id , // Use the correct variable
                'deactivated_by' => $user_id, // Record who deactivated the company
                'timestamp' => now()->toString(),
            ];

            // Log the action in the Tracker model
            Tracker::create([
                'action' => $action,        // Set the action
                'model' => $module,         // Set the module name
                'record_id' => $user->id, // Set the ID of the deactivated company
                'user_id' => $user_id,      // Set the user ID who performed the action
                'details' => json_encode($details), // Convert details to JSON
                'created_at' => now(),      // Timestamp for when the action was logged
                'updated_at' => now(),      // Timestamp for when the action was logged
            ]);

            return redirect()->route('user.index')->with('success', 'User deactivated successfully.');
        }

        // Redirect with an error message if the company is not found or already inactive
        return redirect()->route('user.index')->with('error', 'User not found or already deactivated.');
    }
}
