<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BussinessCategory;
use Illuminate\Http\Request;

class BusinessCategoryController extends Controller
{
    public function index()
    {
        
        $data['page'] = "businessCategory.business_category_list";
        $data['categories'] = BussinessCategory::where('is_active', 1)->orderBy('category_name', 'asc')->get(); 
        return view('admin-main-view')->with($data);
    }

}
