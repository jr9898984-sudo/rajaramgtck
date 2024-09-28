<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Entity_controller extends Controller
{

    function index(){
        $data['page']="entity.entity_list";
        return view('admin-main-view')->with($data);
    }

    function create()
    {
        $data['page']="entity.add_entity";
        return view('admin-main-view')->with($data);
    }

    function store(){
        
    }
    public function addEntity(){

        $data['page']="entity.entity_name";
        return view('admin-main-view')->with($data);
    }
}
