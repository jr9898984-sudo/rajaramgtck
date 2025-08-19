<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\CompanyModel;
use App\Models\CompanyEntity;
use App\Models\BranchEntity;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    //

    public function index()
    {
        $data['userDetails'] = session('user_details');

        // Get counts from models
        $data['companyCount'] = CompanyModel::count();
        $data['entityCount'] = CompanyEntity::count();
        $data['branchCount'] = BranchEntity::count();

        $data['page'] = "dashboard";
        return view('admin-main-view')->with($data);
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
