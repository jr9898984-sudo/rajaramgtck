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
use App\Models\State;
use App\Models\City;
use App\Models\Zone;




use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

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
        $data['bloodgroup'] = BloodGroup::where('is_active', 1)->get(['blood_group_name', 'id']);
        $data['nationalities'] = Nationality::orderBy('nationality_name', 'asc')->get();
        $data['states'] = State::orderBy('state_name', 'asc')->get();
        $data['cities'] = City::orderBy('city_name', 'asc')->get();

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



    public function storePersonalInfo(Request $request, $emp_per_id = null)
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
    
        try {
            if ($emp_per_id) {
                // Update existing record
                $employee = EmployeePersonalDetail::findOrFail($emp_per_id);
                $employee->update($validatedData);
    
                // Redirect to employee details page after update
                return redirect()->route('employee-all-details', ['employee_id' => $employee->emp_per_id])
                                 ->with('success', 'Personal information updated successfully!');
            } else {
                // Create a new record
                $employee = EmployeePersonalDetail::create($validatedData);
    
                // Redirect to employee details page after creation
                return redirect()->route('employee-all-details', ['employee_id' => $employee->emp_per_id])
                                 ->with('success', 'Personal information added successfully!');
            }
        } catch (\Exception $e) {
            // Handle any exception that occurs
            return redirect()->back()->withErrors(['error' => 'An unexpected error occurred: ' . $e->getMessage()]);
        }
    }
    

    
    public function showEmployeeDetails($con_id)
    {
        // Fetch employee personal details by ID
        $personalDetails = EmployeePersonalDetail::findOrFail($con_id);
        
        return view('employee.details', compact('personalDetails'));
    }



    public function storeContactInfo(Request $request, $con_id = null)
    {
        // Validate incoming request data
        $validatedData = $request->validate([
            'mobile_number' => 'required|string|min:10|max:10',
            'alternate_mobile_number' => 'nullable|string|min:10|max:10',
            'official_email' => 'required|email|max:255|unique:emp_contact_info,official_email' . ($con_id ? ',' . $con_id . ',con_id' : ''),
            'personal_email' => 'required|email|max:255',
            'work_phone_number' => 'nullable|string|min:10|max:10',
            'emp_personal_details_id' => 'required|integer',
        ]);
    
        try {
            if ($con_id) {
                // Update existing contact info
                $employee_data = EmpContactInfo::findOrFail($con_id);
                $employee_data->update($validatedData);
    
                return redirect()->route('employee-all-details', ['employee_id' => $employee_data->emp_personal_details_id])
                                 ->with('success', 'Contact information updated successfully!');
            } else {
                // Create a new contact info
                $employee_data = EmpContactInfo::create($validatedData);
    
                return redirect()->route('employee-all-details', ['employee_id' => $employee_data->emp_personal_details_id])
                                 ->with('success', 'Contact information added successfully!');
            }
        } catch (QueryException $e) {
            if ($e->errorInfo[1] == 1062) { // Check for duplicate entry error code
                return redirect()->back()->withErrors(['official_email' => 'This email is already associated with another contact.']);
            }
            
            // Handle other potential errors
            return redirect()->back()->withErrors(['error' => 'An unexpected error occurred.']);
        }
    }
    

    public function storeAddress(Request $request, $addr_id = null)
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
    
        try {
            if ($addr_id) {
                // Update existing address info
                $address_data = AddressDetail::findOrFail($addr_id);
                $address_data->update($validatedData);
    
                return redirect()->route('employee-all-details', ['employee_id' => $address_data->employee_id]) // Change 'employee_id' based on your logic
                                 ->with('success', 'Address details updated successfully!');
            } else {
                // Create a new address info
                $address_data = AddressDetail::create($validatedData);
    
                return redirect()->route('employee-all-details', ['employee_id' => $address_data->employee_id]) // Change 'employee_id' based on your logic
                                 ->with('success', 'Address details stored successfully!');
            }
        } catch (QueryException $e) {
            // Handle potential errors
            return redirect()->back()->withErrors(['error' => 'An unexpected error occurred.']);
        }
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