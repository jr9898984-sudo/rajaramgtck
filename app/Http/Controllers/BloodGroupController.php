<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BloodGroup;
use Illuminate\Http\Request;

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

    public function store(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'blood_group_name' => 'required|string|max:255|unique:blood_group,blood_group_name,' . $request->input('id '), // Ensure zone name is unique, ignoring current record if updating
        ]);
        // Check if company_type_id is provided for updating
        if ($request->input('id')) {
            // Find the existing company type by ID and update it
            $group = BloodGroup::findOrFail($request->input('id'));
            $group->update($request->all());

            return redirect()->route('bloodgroup.index')->with('success', 'Blood Group updated successfully.');
        } else {
            // Create a new company type with the validated data
            BloodGroup::create($request->all() + ['is_active' => 1]); // Set as active by default

            return redirect()->route('bloodgroup.index')->with('success', 'Blood Group created successfully.');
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
    public function destroy(BloodGroup $bloodgroup)
    {
        var_dump($bloodgroup);
        // Deactivate the zone instead of deleting
        $bloodgroup->update(['is_active' => 0]);

        return redirect()->route('bloodgroup.index')->with('success', 'Blood Group deactivated successfully.');
    }
}
