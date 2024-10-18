<?php

namespace App\Http\Controllers;

use App\Models\CompanyModel;
use App\Models\CompanyEntity;
use App\Models\Employee;
use App\Models\PersonalDetail;
use App\Models\Nationality;
use App\Models\EmployeePersonalDetail;
use App\Models\EmpContactInfo;
use App\Models\BloodGroup;
use App\Models\AddressDetail;
use App\Models\IdentityInformation;
use App\Models\JobDetail;
use App\Models\BankDetail;

use Illuminate\Http\Request;

class EmployeeController extends Controller

{

    public function index()
    {

        $data['page'] = "employees.employee_list";
        $data['employee'] = Employee::all()->where('status', 1);
        return view('admin-main-view')->with($data);
    }





    public function showEmpinfo()
    {
        // Define the page to be rendered
        $data['page'] = "employees.employee_details";
    
        // Check if employee_id is present in the query parameters
        if (isset($_GET['employee_id'])) {
            $employeeId = $_GET['employee_id'];
    
            // Fetch the personal details of the employee from the database
            $data['personal_data'] = EmployeePersonalDetail::where('emp_per_id', $employeeId)->first();
    
            // Fetch the contact information of the employee from the database
            $data['contact_data'] = EmpContactInfo::where('emp_personal_details_id', $employeeId)->first();
    
            // Store the retrieved data in the session (if needed)
            if ($data['personal_data']) {
                session(['personal_data' => $data['personal_data']]);
            }
    
        
            
        } else {
            // Handle the case when employee_id is not provided
            $data['error'] = "No employee ID provided.";
        }
    
        // Return the main admin view with the necessary data
        return view('admin-main-view')->with($data);
    }
    
    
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



    public function personal()
    {
        $data['page'] = "employees.personal_detail";
        $data['bloodgroup'] = BloodGroup::where('is_active', 1)->get(['blood_group_name', 'id']);
        $data['nationalities'] = Nationality::orderBy('nationality_name', 'asc')->get();

        return view('admin-main-view')->with($data);
    }


    public function storePersonalInfo(Request $request)
    {
        // Validate incoming request data
        $validatedData = $request->validate([
            'title' => 'required|string|max:10',
            'first_name' => 'required|string|max:50',
            'middle_name' => 'nullable|string|max:50',
            'last_name' => 'required|string|max:50',
            'date_of_birth' => 'required|date',
            'place_of_birth' => 'nullable|string|max:100',
            'gender' => 'required|in:male,female,other',
            'father_name' => 'required|string|max:100',
            'mother_name' => 'required|string|max:100',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',
            'nationality' => 'required|string|max:50',
            'blood_group' => 'nullable|string|max:10',
            'physical_handicapped' => 'required|in:yes,no',
        ]);
        
        $employee_data = EmployeePersonalDetail::create($validatedData);
     
        return redirect()->route('employee-all-details', ['employee_id' => $employee_data->emp_per_id]);
    }
    

    
    public function showEmployeeDetails($id)
    {
        // Fetch employee personal details by ID
        $personalDetails = EmployeePersonalDetail::findOrFail($id);
        
        return view('employee.details', compact('personalDetails'));
    }

    public function storeContactInfo(Request $request)
    {
        // Validate incoming request data
        $validatedData = $request->validate([
            'mobile_number' => 'required|string|min:10|max:10',
            'alternate_mobile_number' => 'nullable|string|min:10|max:10',
            'official_email' => 'required|email|max:255',
            'personal_email' => 'required|email|max:255',
            'work_phone_number' => 'nullable|string|min:10|max:10',
            'per_id' => 'required|integer', // Adjust validation rules as necessary
        ]);
        // Find the record by emp_personal_details_id
        $contactInfo = EmpContactInfo::where('emp_personal_details_id', $validatedData['per_id'])->first();
        
        if ($contactInfo) {
            // Update the existing record
            $contactInfo->update($validatedData);
            
            session(['contact_data' => array_merge($validatedData, [
                'emp_per_id' => $contactInfo->emp_personal_details_id,
                'con_id' => $contactInfo->con_id, // Include the con_id here
            ])]);
    
    
            // Redirect back with success message
            return redirect()->route('employee-all-details')->with('success', 'Contact info updated successfully!');
        } else {
            // Redirect back with an error message if no record was found
            return redirect()->route('employee-all-details')->with('error', 'Contact info not found!');
        }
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
            'aadhaar_card_number' => 'required|string|max:12|min:12',
            'pan_card_number' => 'required|string||nullable|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/',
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
            'statutorylocation_code'=>'required|string|max:100',

            'employment_type'=>'required|string|max:100',
            'employment_status'=>'required|string|max:100',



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

    public function view()
    {
        $data = [
            'page' => 'employees.view_employee',
            'emp_personal_details' => EmployeePersonalDetail::all(),
        ];
    
        return view('admin-main-view')->with($data);
    }
    

}