<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ServiceType;
use Illuminate\Http\Request;

class ServiceTypeController extends Controller
{
    public function index()
    {
        // Retrieve all active cities with their associated states using a join
        $data['page'] = "servicetypes.service_types_list";
        $data['types'] = ServiceType::where('is_active', 1)->orderBy('service_type_name', 'asc')->get(); 
        return view('admin-main-view')->with($data);
    }

    public function create()
    {
        $data['page'] = "servicetypes.add_service_type";
        return view('admin-main-view')->with($data);
    }
    public function store(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'service_type_name' => 'required|string|max:255|unique:service_types,service_type_name,' . $request->input('service_type_id ') . ',service_type_id', // Ensure company type name is unique, ignoring current record if updating
        ]);

        // Check if company_type_id is provided for updating
        if ($request->input('service_type_id')) {
            // Find the existing company type by ID and update it
            $type = ServiceType::findOrFail($request->input('service_type_id'));
            $type->update($request->all());

            return redirect()->route('service-types.index')->with('success', 'Service Type updated successfully.');
        } else {
            // Create a new company type with the validated data
            ServiceType::create($request->all() + ['is_active' => 1]); // Set as active by default

            return redirect()->route('service-types.index')->with('success', 'Service Type created successfully.');
        }
    }
    public function show(string $id)
    {
        $data['page'] = "servicetypes.add_service_type"; 
        $data['edit'] = $id;

        // Retrieve the zone with active status
        $service = ServiceType::where('service_type_id', $id)->where('is_active', 1)->first();

        if (!$service) {
            return redirect()->route('service-types.index')->withErrors(['msg' => 'Service Type not found or is not active.']);
        }

        $data['serviceData'] = $service; // Pass the active zone data to the view
        return view('admin-main-view')->with($data);
    }
    public function destroy(ServiceType $ServiceType)
    {
        var_dump($ServiceType);
        // Deactivate the zone instead of deleting
        $ServiceType->update(['is_active' => 0]);

        return redirect()->route('service-types.index')->with('success', 'Service Type deactivated successfully.');
    }
}
