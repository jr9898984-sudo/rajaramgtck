<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Zone;
use App\Models\State;
use Illuminate\Http\Request;

class CommanController extends Controller
{
    //

    protected $state;
    public function __construct(){
        $this->state = new State();
    }




     function getZones()
    {
     $state = State::find($_GET['state_id']);        ;

        // Fetch zones based on the state_id
        return response()->json(Zone::where('id', $state->zone_id)->get());
    }

    public function getStates()
    {
        $states = $this->state->getStates();
        return response()->json($states);
    }

    public function getStatesAndCitiesByStateName(){
        $data['states'] = $this->state->getStates();
        
        $data['cities']
    }

    public function getCities($state_id)
    {
        $cities = City::where('state_id', $state_id)->get(['id as city_id', 'city_name']);
        return response()->json($cities);
    }


}







