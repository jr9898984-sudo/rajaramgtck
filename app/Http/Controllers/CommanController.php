<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Zone;
use App\Models\State;
use Illuminate\Http\Request;

class CommanController extends Controller
{
    protected $state;
    protected $city;

    public function __construct(State $state, City $city)
    {
        $this->state = $state;
        $this->city = $city;
    }

    // Fetch zones based on state ID
    public function getZones(Request $request)
    {
        $request->validate([
            'state_id' => 'required|integer|exists:states,id',
        ]);

        $state = $this->state->find($request->state_id);

        // If the state or zone is not found, return a clear error
        if (!$state || !$state->zone_id) {
            return response()->json(['error' => 'No zones found for the specified state.'], 404);
        }

        // Fetch the zone using the zone_id from the state
        $zones = Zone::where('id', $state->zone_id)->get(['id as zone_id', 'zone_name']);
        return response()->json($zones);
    }

    // Fetch all states
    public function getStates()
    {
        $states = $this->state->all(['id as state_id', 'state_name']);
        return response()->json($states);
    }

    // Fetch states and cities, grouped by state
    public function getStatesAndCities()
    {
        // Fetch states
        $states = $this->state->all(['id as state_id', 'state_name']);
        
        // Fetch cities and group them by state_id
        $cities = $this->city->all(['id as city_id', 'city_name', 'state_id','alternate_city_name']);
        $citiesByState = $cities->groupBy('state_id');

        return response()->json([
            'states' => $states,
            'cities_by_state' => $citiesByState, // Grouped cities by state
        ]);
    }

    // Fetch cities based on state ID
    public function getCities($state_id)
    {
        $cities = $this->city
            ->where('state_id', $state_id)
            ->get(['id as city_id', 'city_name']);

        // Return an error if no cities are found for the given state
        if ($cities->isEmpty()) {
            return response()->json(['error' => 'No cities found for this state.'], 404);
        }

        return response()->json($cities);
    }


      public function getCitiesDetails($state_id)
    {
        $cities = $this->city
            ->where('state_id', $state_id)
            ->get(['id as city_id', 'city_name']);

        // Return an error if no cities are found for the given state
        if ($cities->isEmpty()) {
            return response()->json(['error' => 'No cities found for this state.'], 404);
        }

        return response()->json($cities);
    }
    
}
