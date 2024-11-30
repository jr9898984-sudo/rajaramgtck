<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\CompanyEntity;
use App\Models\CompanyHolidaysModel;
use App\Models\CompanyModel;
use App\Models\HolidayModel;
use Illuminate\Http\Request;

class HolidaysController extends Controller
{
    public function index()
    {
        $data['userDetails'] = session('user_details');
        $data['page'] = "holidays.company_holidays_list";
        $data['holiday'] = HolidayModel::all()->where('is_active',1);
        return view('admin-main-view')->with($data);
    }
    public function create()
    {
        $data['userDetails'] = session('user_details');
        $data['page'] = "holidays.add_company_holidays";
        $data['companies'] = CompanyModel::where('is_active', 1)->orderBy('company_name', 'asc')->get();
        $entities = CompanyEntity::all();
        $dholidays = HolidayModel::all()->where('is_active',1);
        return view('admin-main-view')->with($data);
    }


}
