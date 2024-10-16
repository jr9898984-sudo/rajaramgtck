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
    public function show(string $id)
    {
        $data['page'] = "bloodgroup.add_bloodgroup"; 
        $data['edit'] = $id;

        // Retrieve the zone with active status
        $bloodgroup = BloodGroup::where('id', $id)->where('is_active', 1)->first();

        if (!$bloodgroup) {
            return redirect()->route('bloodgroup.index')->withErrors(['msg' => 'Comapny Type not found or is not active.']);
        }

        $data['bloodgroupData'] = $bloodgroup; // Pass the active zone data to the view
        return view('admin-main-view')->with($data);
    }
}
