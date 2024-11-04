<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BloodGroup;
use Illuminate\Http\Request;
use App\Models\Tracker;


class BloodGroupController extends Controller
{
    public function index()
    {
        // Retrieve all active cities with their associated states using a join
        $data['page'] = "bloodgroup.bloodgroup_list";
        $data['bloodgroup'] = BloodGroup::where('is_active', 1)->orderBy('blood_group_name', 'asc')->get(); 
        return view('admin-main-view')->with($data);
    }
    public function create()
    {
        $data['page'] = "bloodgroup.add_bloodgroup";
        return view('admin-main-view')->with($data);
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'blood_group_name' => 'required|string|max:255|unique:blood_group,blood_group_name,' . $request->input('id') . ',id', // Ensure company type name is unique, ignoring current record if updating
    //     ]);

    //     // Check if company_type_id is provided for updating
    //     if ($request->input('id')) {
    //         // Find the existing company type by ID and update it
    //         $group = BloodGroup::findOrFail($request->input('id'));
    //         $group->update($request->all());

    //         return redirect()->route('bloodgroup.index')->with('success', 'Blood Group updated successfully.');
    //     } else {
    //         // Create a new company type with the validated data
    //         BloodGroup::create($request->all() + ['is_active' => 1]); // Set as active by default

    //         return redirect()->route('bloodgroup.index')->with('success', 'Blood Group created successfully.');
    //     }
    // }
    
    public function store(Request $request)
    {
        // Validate incoming request data
        $validatedData = $request->validate([
            'blood_group_name' => 'required|string|max:255|unique:blood_group,blood_group_name,' . $request->input('id') . ',id',
        ]);

        // Get the user ID from the request
        $user_id = $request->user()->id;
        $module = 'BloodGroup';
        $action = $request->input('id') ? 'UPDATED' : 'CREATED';

        try {
            if ($request->input('id')) {
                // Update existing blood group
                $bloodGroup = BloodGroup::findOrFail($request->input('id'));
                $oldData = $bloodGroup->getAttributes(); // Capture old data for tracking
                $bloodGroup->update($validatedData); // Update with validated data

                // Prepare tracking details for update
                $details = [
                    'message' => 'Blood group updated',
                    'blood_group_id' => $bloodGroup->id,
                    'updated_by' => $user_id,
                    'old_data' => $oldData,
                    'new_data' => $validatedData,
                    'timestamp' => now()->toString(),
                ];

                // Log the update action
                Tracker::create([
                    'action' => $action,
                    'model' => $module,
                    'record_id' => $bloodGroup->id,
                    'user_id' => $user_id,
                    'details' => json_encode($details),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                return redirect()->route('bloodgroup.index')->with('success', 'Blood Group updated successfully.');
            } else {
                // Create a new blood group
                $bloodGroup = BloodGroup::create($validatedData + ['is_active' => 1]);

                // Prepare tracking details for creation
                $details = [
                    'message' => 'Blood group created',
                    'blood_group_id' => $bloodGroup->id,
                    'created_by' => $user_id,
                    'new_data' => $validatedData,
                    'timestamp' => now()->toString(),
                ];

                // Log the create action
                Tracker::create([
                    'action' => $action,
                    'model' => $module,
                    'record_id' => $bloodGroup->id,
                    'user_id' => $user_id,
                    'details' => json_encode($details),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                return redirect()->route('bloodgroup.index')->with('success', 'Blood Group created successfully.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'An unexpected error occurred: ' . $e->getMessage()]);
        }
    }

    
   
    public function show(string $id)
    {
        $data['page'] = "bloodgroup.add_bloodgroup"; 
        $data['edit'] = $id;

        // Retrieve the zone with active status
        $bloodgroup = BloodGroup::where('id', $id)->where('is_active', 1)->first();

        if (!$bloodgroup) {
            return redirect()->route('bloodgroup.index')->withErrors(['msg' => 'Blood Group not found or is not active.']);
        }

        $data['bloodgroupData'] = $bloodgroup; // Pass the active zone data to the view
        return view('admin-main-view')->with($data);
    }
    // public function destroy(BloodGroup $bloodgroup)
    // {
    //     // Deactivate the zone instead of deleting
    //     $bloodgroup->update(['is_active' => 0]);

    //     return redirect()->route('bloodgroup.index')->with('success', 'Blood Group deactivated successfully.');
    // }
    public function destroy(BloodGroup $bloodgroup, Request $request)
{
    // Get the user ID from the request for tracking purposes
    $user_id = $request->user()->id;
    $module = 'BloodGroup';
    $action = 'DELETED';

    try {
        // Capture the existing blood group data before deactivation
        $oldData = $bloodgroup->getAttributes();

        // Deactivate the blood group instead of deleting
        $bloodgroup->update(['is_active' => 0]);

        // Prepare details for tracking the deactivation
        $details = [
            'message' => 'Blood group deactivated',
            'blood_group_id' => $bloodgroup->id,
            'deleted_by' => $user_id,
            'old_data' => $oldData,
            'timestamp' => now()->toString(),
        ];

        // Log the delete action in the Tracker model
        Tracker::create([
            'action' => $action,
            'model' => $module,
            'record_id' => $bloodgroup->id,
            'user_id' => $user_id,
            'details' => json_encode($details),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Redirect to blood group index page with a success message
        return redirect()->route('bloodgroup.index')->with('success', 'Blood Group deactivated successfully.');
    } catch (\Exception $e) {
        // Handle any exception that occurs during the deactivation process
        return redirect()->back()->withErrors(['error' => 'An unexpected error occurred: ' . $e->getMessage()]);
    }
}

    
}
