<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\State;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index()
    {
        // Retrieve all active cities with their associated states using a join
        $data['page'] = "cities.cities_list";

        $data['cities'] = City::with('state') // Load the state relationship
            ->where('is_active', 1)
            ->whereHas('state', function ($query) {
                $query->where('is_active', 1); // Ensure the state is active
            }) ->orderBy('city_name', 'asc') 

            ->get();

        return view('admin-main-view')->with($data);
    }

    public function create()
    {
        // Show the form for creating a new city
        $data['page'] = "cities.add_cities";
        $data['states'] = State::where('is_active', 1)->get(); // Get active states for the dropdown

        return view('admin-main-view')->with($data);
    }

    public function store(Request $request)
    {
        // Validate the request
        $validatedData = $request->validate([
            'state_id' => 'required|exists:states,id',
            'city_name' => 'required|string|max:255|unique:cityes,city_name,' . $request->input('id'), // Ensure city_name is unique
        ]);

        // Check if it's an update or a new store
        if ($request->input('id') !== '0') {
            // Update the existing city
            $city = City::find($request->input('id'));
            if ($city) {
                $city->state_id = $validatedData['state_id'];
                $city->city_name = $validatedData['city_name'];
                $city->save();
                return redirect()->route('cities.index')->with('success', 'City updated successfully!');
            }
            return back()->withErrors(['msg' => 'City not found.']);
        } else {
            // Create a new city
            City::create([
                'state_id' => $validatedData['state_id'],
                'city_name' => $validatedData['city_name'],
                'is_active' => 1, // Set the city as active by default
            ]);
            return redirect()->route('cities.index')->with('success', 'City created successfully!');
        }

        return back()->withErrors(['msg' => 'An error occurred while saving the city.']);
    }

    public function show(string $id)
    {
        // Show the form for editing the specified city
        $data['page'] = "cities.add_cities";
        $data['edit'] = $id;
        $data['states'] = State::where('is_active', 1)->get();
        
        // Retrieve the city with active status
        $city = City::where('id', $id)->where('is_active', 1)->first();

        if (!$city) {
            return redirect()->route('cities.index')->withErrors(['msg' => 'City not found or is not active.']);
        }

        $data['cityData'] = $city; // Pass the active city data to the view
        return view('admin-main-view')->with($data);
    }

    public function destroy(City $city)
    {
        // Deactivate the city
        $city->update(['is_active' => 0]);

        return redirect()->route('cities.index')->with('success', 'City deactivated successfully.');
    }
}
