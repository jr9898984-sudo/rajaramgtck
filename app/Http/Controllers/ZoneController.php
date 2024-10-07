<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use Illuminate\Http\Request;

class ZoneController extends Controller
{
    public function index()
    {
        // Retrieve all zones and pass to the view
        $data['page'] = "zones.zone_list";
        $data['zones'] = Zone::all();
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
            'zone_name' => 'required|string|max:255|unique:zones,zone_name,' . $request->zone_id, // Ensure zone name is unique, ignoring current record if updating
        ]);
    
        // Check if zone_id is provided for updating
        if ($request->zone_id) {
            // Find the existing zone by ID and update it
            $zone = Zone::findOrFail($request->zone_id);
            $zone->update($request->all());
            
            return redirect()->route('zones.index')->with('success', 'Zone updated successfully.');
        } else {
            // Create a new zone with the validated data
            Zone::create($request->all());
    
            return redirect()->route('zones.index')->with('success', 'Zone created successfully.');
        }
    }
    

    public function show(string $id)
    {
        $data['page'] = "zones.add_zones"; 
        $data['edit'] = $id;
        $data['zoneData'] = Zone::find($id);
        return view('admin-main-view')->with($data);
    }

    


    public function destroy(Zone $zone)
    {
        // Delete the zone
        $zone->delete();

        return redirect()->route('zones.index')->with('success', 'Zone deleted successfully.');
    }
}
