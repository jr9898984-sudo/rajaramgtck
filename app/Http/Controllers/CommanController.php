<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Http\Request;

class CommanController extends Controller
{
    //

    function getCities()
    {
        return response()->json(City::where('state_id',$_GET['state_id'])->get());
    }
}
