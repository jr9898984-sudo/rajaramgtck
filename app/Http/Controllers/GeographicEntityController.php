<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class GeographicEntityController extends Controller
{
    public function geographicEntities()
    {
        // Retrieve data from the database
        $geographicEntities = DB::table('zones')
            ->leftJoin('states', 'states.zone_id', '=', 'zones.id') // Corrected join to link zones with states
            ->leftJoin('cityes', 'states.id', '=', 'cityes.state_id') // Join states and cities
            ->select(
                'zones.id as zone_id',
                'zones.zone_name',
                'zones.is_active as zone_isactive',
                'states.id as state_id',
                'states.state_name',
                'states.is_active as state_isactive',
                'cityes.id as city_id',
                'cityes.city_name',
                'cityes.is_active as city_isactive'
            )
            ->where('zones.is_active', 1) // Filter active zones
            ->get()
            ->groupBy('zone_id'); // Group by zone_id to structure the hierarchy
        
        // Manually structure the data to create the nested hierarchy
        $structuredEntities = $geographicEntities->map(function ($zoneGroup) {
            return [
                'zone_id' => $zoneGroup->first()->zone_id,
                'zone_name' => $zoneGroup->first()->zone_name,
                'zone_isactive' => $zoneGroup->first()->zone_isactive,
                'states' => $zoneGroup->groupBy('state_id')->map(function ($stateGroup) {
                    return [
                        'state_id' => $stateGroup->first()->state_id,
                        'state_name' => $stateGroup->first()->state_name,
                        'state_isactive' => $stateGroup->first()->state_isactive,
                        'cities' => $stateGroup->map(function ($city) {
                            return [
                                'city_id' => $city->city_id,
                                'city_name' => $city->city_name,
                                'city_isactive' => $city->city_isactive
                            ];
                        })
                    ];
                })
            ];
        });

        return $structuredEntities; // Return the structured geographic entities
    }
}
