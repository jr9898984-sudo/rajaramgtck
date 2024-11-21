<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CompanyEntity;
use App\Models\CompanyModel;
use Illuminate\Http\Request;

class DirectorController extends Controller
{
    public function index()
    {
        // Retrieve all active cities with their associated states using a join
        $data['userDetails'] = session('user_details');
        $data['page'] = "directors.add_directors";
        return view('admin-main-view')->with($data);
    }

    public function show(string $id)
    {
        $data['userDetails'] = session('user_details');
        $data['page'] = "directors.add_directors"; 
        $data['edit'] = $id;
        $data['companies'] = CompanyModel::where('is_active', 1)->orderBy('company_name', 'asc')->get();
        $entities = CompanyEntity::all();
        return view('admin-main-view')->with($data);
    }


}
