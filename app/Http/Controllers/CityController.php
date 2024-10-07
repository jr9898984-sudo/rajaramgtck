<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\State;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function index()
    {
        // Fetch all cities
        $cities = City::with('state')->get();
        return view('cities.cities_list', compact('cities'));
    }

    public function create()
    {
        // Fetch all states for the dropdown
        $states = State::all();
        return view('cities.create', compact('states'));
    }

    public function store(Request $request)
    {
        // Validate and store the new city
        $request->validate([
            'state_id' => 'required|exists:states,id',
            'city_name' => 'required|string|max:255',
        ]);

        City::create($request->all());

        return redirect()->route('cities.index')->with('success', 'City created successfully.');
    }

    public function edit(City $city)
    {
        // Fetch all states for the dropdown
        $states = State::all();
        return view('cities.edit', compact('city', 'states'));
    }

    public function update(Request $request, City $city)
    {
        // Validate and update the city
        $request->validate([
            'state_id' => 'required|exists:states,id',
            'city_name' => 'required|string|max:255',
        ]);

        $city->update($request->all());

        return redirect()->route('cities.index')->with('success', 'City updated successfully.');
    }

    public function destroy(City $city)
    {
        // Delete the city
        $city->delete();

        return redirect()->route('cities.index')->with('success', 'City deleted successfully.');
    }
}
