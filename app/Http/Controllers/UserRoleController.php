<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Tracker;
use App\Models\UserRole;
use Illuminate\Http\Request;

class UserRoleController extends Controller
{
    public function index()
    {
        // Retrieve all active cities with their associated states using a join
        $data['userDetails'] = session('user_details');
        $data['page'] = "userRole.user_role_list";
        $data['userrole'] = UserRole::all()->where('is_active',1);
        return view('admin-main-view')->with($data);
    }
    public function create()
    {
        $data['userDetails'] = session('user_details');
        $data['page'] = "userRole.add_user_role";
        return view('admin-main-view')->with($data); // Pass data to the view
    }
    public function store(Request $request)
    {
    // Validate the role name
        $request->validate([
            'user_role_name' => 'required|string|max:255',
        ]);
        if ($request->input('user_role_id')) {
            // Find the existing zone by ID and update it
            $userRole = UserRole::findOrFail($request->input('user_role_id'));
            $userRole->update($request->all());

            // Log the update action in the Tracker model
            $user_id = $request->user_role_id;
            $action = 'UPDATED';
            $module = 'User Role';
            $details = [
                'message' => 'User Role updated',
                'role_name' => $userRole->user_role_name,
                'role_id' => $userRole->user_role_id,
                'updated_by' => $user_id,
                'timestamp' => now()->toString(),
            ];

            Tracker::create([
                'action' => $action,
                'model' => $module,
                'record_id' => $userRole->user_role_id,
                'user_id' => $user_id,
                'details' => json_encode($details),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            return redirect()->route('user-role.index')->with('success', 'User Role updated successfully.');
            } else {
                // Create a new zone with the validated data
                $usersRole = UserRole::create($request->all());
                $insertedId = $usersRole->user_role_id;
                $user_id = $request->user_id;
                $action = 'ADDED';
                $module = 'User Role';
                $details = [
                    'message' => 'User added',
                    'user_name' => $usersRole->user_role_name,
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
                return redirect()->route('user-role.index')->with('success', 'User Role created successfully.');
            }


        if ($request->input('user_role_id')) {  // Remove the extra space
            // Access a single model instance
            $role = UserRole::findOrFail($request->input('user_role_id')); // Corrected input
            $role->update($request->only(['user_role_name'])); // Update only specific fields

            return redirect()->route('user-role.index')->with('success', 'Role updated successfully.');
        } else {
            // Create a new role
            UserRole::create($request->only(['user_role_name'])); // Create with specific fields

            return redirect()->route('user-role.index')->with('success', 'Role created successfully.');
        }
    }



    public function show(string $id)
    {
        $data['userDetails'] = session('user_details');
        $data['page'] = "userRole.add_user_role"; 
        $data['edit'] = $id;

        // Retrieve the zone with active status
        $role = UserRole::where('user_role_id', $id)->first();

        if (!$role) {
            return redirect()->route('user-role.index')->withErrors(['msg' => 'User role not found.']);
        }

        $data['roleData'] = $role;
        return view('admin-main-view')->with($data);
    }
    // public function destroy($id)
    // {
    //     // Step 1: Find the user by ID
    //     $user = UserRole::find($id);
    //     // Step 2: Check if the user exists
    //     if (!$user) {
    //         return redirect()->route('user-role.index')->withErrors(['msg' => 'User role not found.']);
    //     }
    //     // Step 3: Delete the user
    //     $user->delete();
    //     // Step 4: Redirect with success message
    //     return redirect()->route('user-role.index')->with('success', 'User role deleted successfully!');
    // }

    public function destroy(Request $request, string $id)
    {   
        // Attempt to find the company by its ID and check if it is active
        $userRole = UserRole::where('user_role_id', $id)->where('is_active', 1)->first();
    
        if ($userRole) {
            // Update the is_active status to 0 to deactivate the company
            $userRole->update(['is_active' => 0]);
    
            // Get necessary details for logging
            $user_id = $request->user()->id; // Get the user ID from the authenticated user
            $action = 'DELETED'; // Define the action
            $module = 'User Role'; // Define the module
    
            // Prepare details for logging
            $details = [
                'message' => 'User Role deactivated', // Change to deactivated for clarity
                'user_role_name' => $userRole->user_role_name,
                'user_role_id' => $userRole->user_role_id , // Use the correct variable
                'deactivated_by' => $user_id, // Record who deactivated the company
                'timestamp' => now()->toString(),
            ];
    
            // Log the action in the Tracker model
            Tracker::create([
                'action' => $action,        // Set the action
                'model' => $module,         // Set the module name
                'record_id' => $userRole->user_role_id, // Set the ID of the deactivated company
                'user_id' => $user_id,      // Set the user ID who performed the action
                'details' => json_encode($details), // Convert details to JSON
                'created_at' => now(),      // Timestamp for when the action was logged
                'updated_at' => now(),      // Timestamp for when the action was logged
            ]);
    
            return redirect()->route('user-role.index')->with('success', 'User role deactivated successfully.');
        }
    
        // Redirect with an error message if the company is not found or already inactive
        return redirect()->route('user-role.index')->with('error', 'User role not found or already deactivated.');
    }
    
}
