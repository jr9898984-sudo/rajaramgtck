<?php

namespace App\Http\Controllers;

use App\Models\CompanyModel;
use App\Models\CompanyEntity;
use App\Models\Employee;
use App\Models\PersonalDetail;
use App\Models\ContactDetail;
use App\Models\AddressDetail;
use App\Models\IdentityInformation;
use App\Models\JobDetail;
use App\Models\BankDetail; 
use Illuminate\Http\Request;

class EmployeeController extends Controller
{ 
    // Edit Employee
    public function edit()
    {
        $data['page'] = "employees.edit_employee"; 
        $data['company'] = CompanyModel::where('status', 1)->get();        
        $data['company'] = CompanyEntity::where('status', 1)->get();
        return view('admin-main-view')->with($data); 
    }
    
    // Create Employee View
    public function create()
    {
        $data['page'] = "employees.add_employee"; 
        $data['companies'] = CompanyModel::where('status', 1)->get();
        return view('admin-main-view')->with($data); 
    }

    // Store Employee (Personal Info)
    public function store(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'employee_id' => 'required|integer',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
        ]);
        
        // Create a new employee record
        PersonalDetail::create($request->all());
    
        // Redirect or return success response
        return redirect('/add-employee')->with('success', 'Personal information successfully Inserted!');
    }

    // Get All Entities
    public function getAllEntities()
    {
        $entities = CompanyEntity::all();
        return response()->json($entities);
    }

    // Get All Companies
    public function getAllCompany()
    {
        $companies = CompanyModel::all();
        return response()->json($companies);
    }

    // Personal Information View
    public function personal()
    {
        $data['page'] = "employees.personal_detail"; 
        return view('admin-main-view')->with($data); 
    }

    // Contact Details View
    public function contact()
    {
        $data['page'] = "employees.contact_detail"; 
        return view('admin-main-view')->with($data); 
    }

    // Address Details View
    public function address()
    {
        $data['page'] = "employees.address_detail"; 
        return view('admin-main-view')->with($data); 
    }

    // Identification Information View
    public function identity()
    {
        $data['page'] = "employees.identity_information_detail"; 
        return view('admin-main-view')->with($data); 
    }

    // Job Information View
    public function job()
    {
        $data['page'] = "employees.job_detail"; 
        return view('admin-main-view')->with($data); 
    }

    // Bank Information View
    public function bank()
    {
        $data['page'] = "employees.bank_detail"; 
        return view('admin-main-view')->with($data); 
    }

    // Store Personal Information
    public function storePersonalInfo(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'dob' => 'required|date',
            'gender' => 'required|string|max:10',
        ]);

        PersonalDetail::create($validatedData);

        return redirect()->back()->with('success', 'Personal details stored successfully!');
    }

    // Store Contact Information
    public function storeContactInfo(Request $request)
    {
        $validatedData = $request->validate([
            'phone' => 'required|string|max:15',
            'email' => 'required|email|max:255',
        ]);

        ContactDetail::create($validatedData);

        return redirect()->back()->with('success', 'Contact details stored successfully!');
    }

    // Store Address Information
    public function storeAddress(Request $request)
    {
        $validatedData = $request->validate([
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'zip_code' => 'required|string|max:10',
        ]);

        AddressDetail::create($validatedData);

        return redirect()->back()->with('success', 'Address details stored successfully!');
    }

    // Store Identity Information
    public function storeIdentityInfo(Request $request)
    {
        $validatedData = $request->validate([
            'aadhaar_card_number' => 'required|string|max:50',
            'pan_card_number' => 'required|string|max:50',
        ]);

        IdentityInformation::create($validatedData);

        return redirect()->back()->with('success', 'Identity information stored successfully!');
    }

    // Store Job Information
    public function storeJobInfo(Request $request)
    {
        $validatedData = $request->validate([
            'job_title' => 'required|string|max:255',
            'department' => 'required|string|max:100',
            'start_date' => 'required|date',
            'company_entity_name'=>'required|string|max:100',
            'business_unit'=>'required|string|max:100',
            'department'=>'required|string|max:100',
            'sub_department'=>'required|string|max:100',
            'function'=>'required|string|max:100',
            'sub_function'=>'required|string|max:100',
            'zone'=>'required|string|max:100',
            'grade'=>'required|string|max:100',
            'brand'=>'required|string|max:100',
            'designation'=>'required|string|max:100',
            'reporting_manager_name'=>'required|string|max:100',
            'work_location'=>'required|string|max:100',
            'statutory_state'=>'required|string|max:100',
            'statutory_city'=>'required|string|max:100',
            'statutorylocation_code'=>'required|string|max:100',
            'statutory_location_name'=>'required|string|max:100',
            'employment_type'=>'required|string|max:100',
            'employment_status'=>'required|string|max:100',
            
            

        ]);

        JobDetail::create($validatedData);

        return redirect()->back()->with('success', 'Job details stored successfully!');
    }

    // Store Bank Information
    public function storeBankInfo(Request $request)
    {
        $validatedData = $request->validate([
            'bank_name' => 'required|string|max:100',
            'bank_account_number' => 'required|string|max:18|min:9',
            'ifsc_code' => 'required|string|max:11',
            'account_holder_name'=>'required|string|max:11',
        ]);

        BankDetail::create($validatedData);

        return redirect()->back()->with('success', 'Bank information stored successfully!');
    }
}
