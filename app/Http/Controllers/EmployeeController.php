<?php

namespace App\Http\Controllers;

use App\Models\CompanyModel;
use App\Models\CompanyEntity;
use App\Models\Employee;
use App\Models\PersonalDetail;
use App\Models\EmpContactInfo;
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
        // Validate incoming request data
        $validatedData = $request->validate([
            'employee_id' => 'required|integer|unique:personal_detail,employee_id',
            'first_name' => 'required|nullable|string|max:255',
            'middle_name' => 'required|nullable|string|max:255',
            'last_name' => 'required|nullable|string|max:255',
            'full_name' => 'required|nullable|string|max:255',
            'date_of_birth' => 'required|nullable|date',
            'age' => 'required|nullable|integer',
            'place_of_birth' => 'required|nullable|string|max:255',
            'father_name' => 'required|nullable|string|max:255',
            'mother_name' => 'required|nullable|string|max:255',
            'marital_status' => 'required|nullable|string|in:single,married,divorced,widowed',
        ]);

        // Insert validated data into the personal_detail table
        PersonalDetail::create($validatedData);

        // Redirect back with success message
        return redirect()->back()->with('success', 'Personal details stored successfully!');
    }


    public function storeContactInfo(Request $request)
    {
        // Validate incoming request data
        $validatedData = $request->validate([
            'mobile_number' => 'required|string|min:10|max:10',
            'alternate_mobile_number' => 'required|nullable|string|min:10|max:10',
            'official_email' => 'required|email|max:255',
            'personal_email' => 'required|email|max:255',
            'work_phone_number' => 'required|nullable|string|min:10|max:10',
        ]);

        // Create a new record in the contact_detail table
        EmpContactInfo::create($validatedData);

        // Redirect back with success message
        return redirect()->back()->with('success', 'Contact details stored successfully!');
    }


    // Store Address Information
    public function storeAddress(Request $request)
{
    // Validate the incoming request data
    $validatedData = $request->validate([
        'current_city' => 'required|string|max:100',
        'current_state' => 'required|string|max:100',
        'current_zip_code' => 'required|string|max:10',
        'current_country' => 'required|string|max:100',
        'current_address_line1' => 'required|string|max:255',

        'permanent_city' => 'required|string|max:100',
        'permanent_state' => 'required|string|max:100',
        'permanent_zip_code' => 'required|string|max:10',
        'permanent_country' => 'required|string|max:100',
        'permanent_address_line1' => 'required|string|max:255',
    ]);

    // Create a new AddressDetail record with validated data
    AddressDetail::create($validatedData);

    // Redirect back with a success message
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
        // Validate the incoming request data
        $validatedData = $request->validate([
            'company_entity_name' => 'required|string|max:255',
            'business_unit' => 'required|string|max:100',
            'department' => 'required|string|max:100',
            'start_date' => 'required|date',
            'entity_name'=>'required|string|max:100',
            'business_unit'=>'required|string|max:100',
            'department'=>'required|string|max:100',
            'sub_department'=>'required|string|max:100',
            'function'=>'required|string|max:100',
            'sub_function'=>'required|string|max:100',
            'zone'=>'required|string|max:100',
            'grade'=>'required|string|max:100',
            'band'=>'required|string|max:100',
            'designation'=>'required|string|max:100',
            'reporting_manager_name'=>'required|string|max:100',
            'work_location'=>'required|string|max:100',
            'statutory_state'=>'required|string|max:100',
            'statutory_city'=>'required|string|max:100',
            'statutory_location_code'=>'required|string|max:100',
            'statutory_location_name'=>'required|string|max:100',
            'employee_status'=>'required|string|max:100',
            'employment_type'=>'required|string|max:100',
            'employment_status'=>'required|string|max:100',



=========
            'sub_department' => 'nullable|string|max:100',
            'function' => 'required|string|max:100',
            'sub_function' => 'nullable|string|max:100',
            'zone' => 'nullable|string|max:100',
            'grade' => 'nullable|string|max:100',
            'brand' => 'nullable|string|max:100',
            'designation' => 'required|string|max:100',
            'reporting_manager_name' => 'nullable|string|max:100',
            'work_location' => 'required|string|max:255',
            'statutory_state' => 'nullable|string|max:100',
            'statutory_city' => 'nullable|string|max:100',
            'statutory_location_code' => 'nullable|string|max:50',
            'statutory_location_name' => 'nullable|string|max:100',
            'employment_type' => 'required|in:fulltime,FTC,offroll,consultant', // Ensure it's one of the allowed values
            'employee_status' => 'nullable|string|max:100',
>>>>>>>>> Temporary merge branch 2
        ]);

        // Create a new job detail record in the database
        JobDetail::create($validatedData);

        // Redirect back with a success message
        return redirect()->back()->with('success', 'Job details stored successfully!');
    }

    // Store Bank Information
    public function storeBankInfo(Request $request)
    {
        $validatedData = $request->validate([
            'bank_name' => 'required|string|max:100',
            'account_holder_name' => 'required|string|max:100',
            'bank_account_number' => 'required|string|max:20|unique:bank_detail,bank_account_number',
            'ifsc_code' => 'required|string|max:11',
            'account_holder_name'=>'required|string|max:11',
        ]);
        BankDetail::create($validatedData);

        return redirect()->back()->with('success', 'Bank information stored successfully!');
    }
    public function show(string $id)
    {
        $data['page']="branch.add_branch";
        $data['edit']=1;
        $data['employeeData']=Employee::find($id);

        return view('admin-main-view')->with($data);
    }
}
