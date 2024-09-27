<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Entity_controller extends Controller
{
    public function addEntity(){

        $data['page']="entity.entity_name";
        return view('admin-main-view')->with($data);
    }
}
