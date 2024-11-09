<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\Zone;
use App\Models\State;
use Illuminate\Http\Request;

class CommanController extends Controller
{
    //

    function getCities()
    {
        return response()->json(City::where('state_id',$_GET['state_id'])->get());
    }


     function getZones()
    {
     $state = State::find($_GET['state_id']);        ;
    
        // Fetch zones based on the state_id
        return response()->json(Zone::where('id', $state->zone_id)->get());
    }
    
    
}







