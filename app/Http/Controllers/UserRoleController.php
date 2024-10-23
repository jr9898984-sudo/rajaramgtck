<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\UserRole;
use Illuminate\Http\Request;

class UserRoleController extends Controller
{
    public function index()
    {
        // Retrieve all active cities with their associated states using a join
        $data['page'] = "userRole.user_role_list";
        $data['userrole'] = UserRole::all();
        return view('admin-main-view')->with($data);
    }
    public function create()
    {
        $data['page'] = "userRole.add_user_role";
        return view('admin-main-view')->with($data); // Pass data to the view
    }
    public function store(Request $request)
    {
    // Validate the role name
        $request->validate([
            'user_role_name' => 'required|string|max:255',
        ]);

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
    public function destroy($id)
    {
        // Step 1: Find the user by ID
        $user = UserRole::find($id);
        // Step 2: Check if the user exists
        if (!$user) {
            return redirect()->route('user-role.index')->withErrors(['msg' => 'User role not found.']);
        }
        // Step 3: Delete the user
        $user->delete();
        // Step 4: Redirect with success message
        return redirect()->route('user-role.index')->with('success', 'User role deleted successfully!');
    }
    
}
