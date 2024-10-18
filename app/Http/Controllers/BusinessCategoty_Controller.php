<?php

namespace App\Http\Controllers;

use App\Models\BussinessCategory;
use Illuminate\Http\Request;

class BusinessCategoty_Controller extends Controller
{
    public function show(string $id)
    {
        $data['page'] = "branch.add_branch";
        $data['business_category'] = BussinessCategory::where('is_active',1);
        return view('admin-main-view')->with($data);
}
}





