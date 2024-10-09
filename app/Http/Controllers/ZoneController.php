<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use Illuminate\Http\Request;

class ZoneController extends Controller
{
    public function index()
    {
        // Retrieve all active zones and pass to the view
        $data['page'] = "zones.zone_list";
        $data['zones'] = Zone::where('is_active', 1)->orderBy('zone_name', 'asc')->get(); 
        return view('admin-main-view')->with($data);
    }

    public function create()
    {
        // Show the form for creating a new zone
        $data['page'] = "zones.add_zones";
        return view('admin-main-view')->with($data);
    }

    public function store(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'zone_name' => 'required|string|max:255|unique:zones,zone_name,' . $request->input('id'), // Ensure zone name is unique, ignoring current record if updating
        ]);

        // Check if zone_id is provided for updating
        if ($request->input('id')) {
            // Find the existing zone by ID and update it
            $zone = Zone::findOrFail($request->input('id'));
            $zone->update($request->all());
            
            return redirect()->route('zones.index')->with('success', 'Zone updated successfully.');
        } else {
            // Create a new zone with the validated data
            Zone::create($request->all() + ['is_active' => 1]); // Set as active by default
    
            return redirect()->route('zones.index')->with('success', 'Zone created successfully.');
        }
    }

    public function show(string $id)
    {
        $data['page'] = "zones.add_zones"; 
        $data['edit'] = $id;

        // Retrieve the zone with active status
        $zone = Zone::where('id', $id)->where('is_active', 1)->first();

        if (!$zone) {
            return redirect()->route('zones.index')->withErrors(['msg' => 'Zone not found or is not active.']);
        }

        $data['zoneData'] = $zone; // Pass the active zone data to the view
        return view('admin-main-view')->with($data);
    }

    public function destroy(Zone $zone)
    {
        // Deactivate the zone instead of deleting
        $zone->update(['is_active' => 0]);

        return redirect()->route('zones.index')->with('success', 'Zone deactivated successfully.');
    }
}
