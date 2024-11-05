<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use Illuminate\Http\Request;
use App\Models\Tracker;

class ZoneController extends Controller
{
    public function index()
    {
        // Retrieve all active zones and pass to the view
        $data['userDetails'] = session('user_details');

        $data['page'] = "zones.zone_list";
        $data['zones'] = Zone::where('is_active', 1)->orderBy('zone_name', 'asc')->get(); 
        return view('admin-main-view')->with($data);
    }

    public function create()
    {
        // Show the form for creating a new zone
        $data['userDetails'] = session('user_details');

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

                // Log the update action in the Tracker model
                $user_id = $request->user_id;
                $action = 'UPDATED';
                $module = 'Zone';
                $details = [
                    'message' => 'Zone updated',
                    'zone_name' => $zone->zone_name,
                    'zone_id' => $zone->id,
                    'updated_by' => $user_id,
                    'timestamp' => now()->toString(),
                ];

                Tracker::create([
                    'action' => $action,
                    'model' => $module,
                    'record_id' => $zone->id,
                    'user_id' => $user_id,
                    'details' => json_encode($details),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                return redirect()->route('zones.index')->with('success', 'Zone updated successfully.');
            } else {
                // Create a new zone with the validated data
                $zone_details = Zone::create($request->all());
                $insertedId = $zone_details->id;
                $user_id = $request->user_id;
                $action = 'ADDED';
                $module = 'Zone';
                $details = [
                    'message' => 'Zone added',
                    'zone_name' => $zone_details->zone_name,
                    'zone_id' => $insertedId,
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

                return redirect()->route('zones.index')->with('success', 'Zone created successfully.');
            }
        }

    
    public function show(string $id)
    {
        $data['userDetails'] = session('user_details');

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
    public function destroy(Request $request, Zone $zone)
    {
        // Check if the zone is already active
        if ($zone->is_active) {
            // Deactivate the zone
            $zone->update(['is_active' => 0]);
    
            // Log details for deactivation in the tracker
            $user_id = $request->user()->id;  // Get the user ID from the authenticated user
            $action = 'DELETED';               // Define the action
            $module = 'Zone';                  // Define the module name
    
            // Prepare details for logging
            $details = [
                'message' => 'Zone deactivated',       // Message for clarity
                'zone_name' => $zone->name,            // Use the actual zone name variable
                'zone_id' => $zone->id,                // Use the correct variable for ID
                'deactivated_by' => $user_id,          // Record who deactivated the zone
                'timestamp' => now()->toString(),      // Timestamp of deactivation
            ];
    
            // Log the action in the Tracker model
            Tracker::create([
                'action' => $action,                  // Set the action
                'model' => $module,                   // Set the module name
                'record_id' => $zone->id,             // Set the ID of the deactivated zone
                'user_id' => $user_id,                // Set the user ID who performed the action
                'details' => json_encode($details),   // Convert details to JSON
                'created_at' => now(),                // Timestamp for when the action was logged
                'updated_at' => now(),                // Timestamp for when the action was logged
            ]);
    
            return redirect()->route('zones.index')->with('success', 'Zone deactivated successfully.');
        }
    
        // Redirect with an error message if the zone is already inactive
        return redirect()->route('zones.index')->with('error', 'Zone not found or already deactivated.');
    }
}    
