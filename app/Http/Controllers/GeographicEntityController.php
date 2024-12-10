<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class GeographicEntityController extends Controller
{
    /**
     * Retrieve hierarchical data for geographic entities (states, cities, zones).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        // Retrieve data from the database
        $geographicEntities = DB::table('states')
            ->join('cities', 'states.state_id', '=', 'cities.state_id', 'left')
            ->join('zones', 'cities.city_id', '=', 'zones.city_id', 'left') // Correct the join
            ->select(
                'states.state_id',
                'states.state_name',
                'states.is_active as state_isactive',
                'cities.city_id',
                'cities.city_name',
                'cities.is_active as city_isactive',
                'zones.zone_id',
                'zones.zone_name',
                'zones.is_active as zone_isactive'
            )
            ->where('states.is_active', 1) // Filter active states
            ->get()
            ->groupBy('state_id') // Group by state_id to structure the hierarchy
            ->map(function ($stateGroup) {
                $firstState = $stateGroup->first();

                return [
                    'state_id' => $firstState->state_id,
                    'state_name' => $firstState->state_name,
                    'state_isactive' => $firstState->state_isactive,
                    'cities' => $stateGroup->groupBy('city_id')->map(function ($cityGroup) {
                        $firstCity = $cityGroup->first();

                        return [
                            'city_id' => $firstCity->city_id,
                            'city_name' => $firstCity->city_name,
                            'city_isactive' => $firstCity->city_isactive,
                            'zones' => $cityGroup->map(function ($zone) {
                                return [
                                    'zone_id' => $zone->zone_id,
                                    'zone_name' => $zone->zone_name,
                                    'zone_isactive' => $zone->zone_isactive,
                                ];
                            })->unique()->values()->toArray(),
                        ];
                    })->values()->toArray(),
                ];
            })->values()->toArray();

        // Return the data as JSON
        return response()->json($geographicEntities);
    }
}
