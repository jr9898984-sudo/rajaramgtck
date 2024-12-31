<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Log;
use App\Models\CompanyModel;
use App\Models\CompanyEntity;
use App\Models\BranchEntity;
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
use App\Models\EmpJobDetail;
use App\Models\Designation;
use App\Models\Department;
use App\Models\EmpCompanyTable;
use App\Models\EmpJobsDeptDetail;
use App\Models\EmpWorkLocation;
use App\Models\EmployeeContributionDetail;
use App\Models\EducationDetail;
use App\Models\Empexperienedetails;
use App\Models\AllEmployeeDetails;


use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Storage;
use App\Models\State;
use App\Models\City;
use App\Models\Religion;
use App\Models\Tracker;
use Carbon\Carbon;
use App\Models\Zone;

use Illuminate\Validation\Rule;



use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class EmployeeController extends Controller

{
 // Assuming the correct namespace is imported for both controllers


    protected $CompanyHierarchyController;
    protected $GeographicEntityController;

    // Single constructor that injects both controllers
    public function __construct(GeographicEntityController $GeographicEntityController, CompanyHierarchyController $CompanyHierarchyController)
    {
        // Initialize both controllers
        $this->GeographicEntityController = $GeographicEntityController;
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }



    public function index()
    {

        $data['userDetails'] = session('user_details');
        $data['page'] = "employees.employee_list";
        $data['employee'] = Employee::all()->where('status', 1)->where('is_active', 1);
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();


        return view('admin-main-view')->with($data);
    }


    public function showEmpinfo()
    {
        // Fetch necessary data for the page
        $data['page'] = "employees.employee_details";
        $data['bloodgroup'] = BloodGroup::where('is_active', 1)->get(['blood_group_name', 'id']);
        $data['nationalities'] = Nationality::orderBy('nationality_name', 'asc')->get();
        $data['religions'] = Religion::orderBy('name', 'asc')->get();
        $data['states'] = State::orderBy('state_name', 'asc')->get();
        $data['cities'] = City::orderBy('city_name', 'asc')->get();
        $data['zones'] = Zone::orderBy('zone_name', 'asc')->get();
        // $data['companies'] = CompanyModel::where('is_active', 1)->orderBy('company_name', 'asc')->get();
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $data['statesandcitiesandzones'] = $this->GeographicEntityController->geographicEntities();


        $data['designations'] = Designation::where('is_active', 1)->orderBy('designation_name', 'asc')->get();

        // Fetch departments for dropdown or display
        $data['department'] = Department::where('is_active', 1)->orderBy('department_name', 'asc')->get();

        $data['layouts']  = [
            'employees.employee_personal_layouts',
            'employees.employee_contact_layouts',
            'employees.employee_address_layouts ',
            'employees.employee_bank_layouts',
            'employees.employee_identity_layouts',
            'employees.employee_education_layouts',
            'employees.employee_pervious_exp_layouts',
            'employees.employee_job_layouts',
        ];


        $data['modalFiles'] = [
            'employees.job_form_modal_pop_up',
            'employees.identity_form_modal_pop_up',
            'employees.bank_form_modal_pop_up',
            'employees.address_form_modal_pop_up',
            'employees.contact_form_modal_pop_up',
            'employees.personal_form_modal_pop_up',
            'employees.education_form_modal_pop_up',
            'employees.previous_exp_form_modal_pop_up',
                        // Add more modal file paths as needed
        ];

        if (isset($_GET['employee_id'])) {
            $employeeId = $_GET['employee_id'];

            $data['education_data'] = EducationDetail::where('employee_personal_id', $employeeId)->get();
            if ($data['education_data']) {
                $data['education_img_path'] = $this->getImagePath($data['education_data']['education_doc_image_path'] ?? null);
            }

            $data['exp_data'] = Empexperienedetails::select('emp_experience_details.*', 'states.state_name', 'cityes.city_name')
            ->leftJoin('states', 'emp_experience_details.state_id', '=', 'states.id')
            ->leftJoin('cityes', 'emp_experience_details.city_id', '=', 'cityes.id')
            ->where('emp_experience_details.employee_personal_id', $employeeId)
            ->get();

        // If there are any documents associated with experience
        if ($data['exp_data']) {
            $data['exp_doc_path'] = $this->getImagePath($data['exp_data']->pluck('exp_doc_image_path'));
        }




            // Fetch active designations

            // Fetch employee details
            $data['personal_data'] = EmployeePersonalDetail::where('emp_per_id', $employeeId)->first();
            if ($data['personal_data']) {
                $data['handicapped_img_path'] = $this->getImagePath($data['personal_data']['handicapped_doc_image_path'] ?? null);
            }
            $data['contact_data'] = EmpContactInfo::where('emp_personal_details_id', $employeeId)->first();
            $data['payment_data'] = BankDetail::where('emp_personal_details_id', $employeeId)->first();

            if ($data['payment_data']) {
                $data['bank_img_path'] = $this->getImagePath($data['payment_data']['bank_doc_image_path'] ?? null);
            }

            // Fetch address details
            $data['address_data'] = AddressDetail::select('address_details.*', 'cityes.city_name', 'states.state_name', 'permanent_states.state_name as permanent_state', 'permanent_city.city_name as permanent_city')
                ->leftJoin('states', 'address_details.current_state', '=', 'states.id')
                ->leftJoin('cityes', 'address_details.current_city', '=', 'cityes.id')
                ->leftJoin('states as permanent_states', 'address_details.permanent_state', '=', 'permanent_states.id')
                ->leftJoin('cityes as permanent_city', 'address_details.permanent_city', '=', 'permanent_city.id')
                ->where('address_details.emp_personal_details_id', $employeeId)
                ->first();

            // Fetch identity and job details
            $identityData = IdentityInformation::where('emp_personal_details_id', $employeeId)->first();
            $data['identity_data'] = $identityData;

            if ($identityData) {
                $data['aadhaar_image_path'] = $this->getImagePath($identityData['adhar_image_path'] ?? null);
                $data['pan_image_path'] = $this->getImagePath($identityData['pdf_image_path'] ?? null);
            }
            $data['job_data'] = EmpCompanyTable::select(
                'emp_company_table.*',
                'emp_jobs_dept_detail.*',
                'emp_work_location.*',
                'company_entity.entity_name as entity_name', // Company entity name
                'company_branch.branch_name as branch_name', // Branch name
                'company.company_name as company_name', // Company name
                'statutory_zone.zone_name as statutory_zone_name', // Statutory zone
                'working_zone.zone_name as working_zone_name', // Working zone
                'working_states.state_name as working_state_name', // Working state
                'working_cityes.city_name as working_city_name', // Working city
                'statutory_states.state_name as statutory_state_name', // Statutory state
                'statutory_cityes.city_name as statutory_city_name', // Statutory city
                'department.department_name as department_name', // Department name
                'designation.designation_name as designation_name', // Designation name
                'employee_personal_details.title', // Title
                'employee_personal_details.first_name', // First Name
                'employee_personal_details.middle_name', // Middle Name
                'employee_personal_details.last_name' // Last Name
            )
            ->join('emp_jobs_dept_detail', 'emp_jobs_dept_detail.employee_personal_id', '=', 'emp_company_table.employee_personal_id')
            ->join('emp_work_location', 'emp_work_location.employee_personal_id', '=', 'emp_company_table.employee_personal_id')
            ->join('company', 'emp_company_table.company_id', '=', 'company.company_id')
            ->join('company_entity', 'emp_company_table.company_entity_id', '=', 'company_entity.company_entity_id')
            ->join('company_branch', 'emp_company_table.company_branch_id', '=', 'company_branch.branch_entity_id')
            ->leftJoin('zones as statutory_zone', 'emp_work_location.statutory_zone', '=', 'statutory_zone.id') // Statutory zone
            ->leftJoin('zones as working_zone', 'emp_work_location.working_zone', '=', 'working_zone.id') // Working zone
            ->leftJoin('states as working_states', 'emp_work_location.working_state', '=', 'working_states.id') // Working state
            ->leftJoin('cityes as working_cityes', 'emp_work_location.working_city', '=', 'working_cityes.id') // Working city
            ->leftJoin('states as statutory_states', 'emp_work_location.statutory_state', '=', 'statutory_states.id') // Statutory state
            ->leftJoin('cityes as statutory_cityes', 'emp_work_location.statutory_city', '=', 'statutory_cityes.id') // Statutory city
            ->leftJoin('department', 'emp_jobs_dept_detail.department', '=', 'department.department_id') // Department
            ->leftJoin('designation', 'emp_jobs_dept_detail.designation', '=', 'designation.designation_id') // Designation
            // Join for personal details
            ->join('employee_personal_details', 'emp_company_table.employee_personal_id', '=', 'employee_personal_details.emp_per_id') // Personal details join
            // Filter by employee ID
            ->where('emp_company_table.employee_personal_id', $employeeId)
            ->first();


        } else {
            // Handle the case when employee_id is not provided
            $data['error'] = "No employee ID provided.";
            return view('admin-main-view')->with($data); // Optionally, redirect or render an error view
        }

        // Return the main admin view with the necessary data
        return view('admin-main-view')->with($data);
    }

        private function getImagePath($imagePath)
    {
        if (!$imagePath) return null;

        $extension = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
        $imagePaths = [
            'png'  => '../assets/images/layouts/page-7/image2.svg',
            'jpg'  => '../assets/images/layouts/page-7/image2.svg',
            'jpeg' => '../assets/images/layouts/page-7/image2.svg',
            'svg'  => '../assets/images/layouts/page-7/image2.svg',
            'pdf'  => '../assets/images/layouts/page-7/pdf.png',
            'doc'  => '../assets/images/layouts/page-7/doc.png',
            'docx' => '../assets/images/layouts/page-7/doc.png',
        ];

        return $imagePaths[$extension] ?? null;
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
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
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
        $data['department'] = Department::orderBy('department_name', 'asc')->get();
        $data['designations'] = Designation::orderBy('designation_name', 'asc')->get();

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
        $data['religions'] = Religion::orderBy('name', 'asc')->get();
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
            'religion' => 'required|string',
            'nationality' => 'required|string|max:50',
            'blood_group' => 'nullable|string|max:10',
            'physical_handicapped' => 'required|in:yes,no',
            'handicapped_file' => '|nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ]);

        $age = Carbon::parse($validatedData['date_of_birth'])->age;
        $validatedData['age'] = $age;

        // $validatedData['handicapped_file_path'] = null;
        if ($validatedData['physical_handicapped'] === 'no') {
            $validatedData['handicapped_doc_image_path'] = null;
        } else {
            $validatedData['handicapped_doc_image_path'] = $validatedData['handicapped_file'] ?? null;
        }
        try {
            if ($request->hasFile('handicapped_file') && $validatedData['physical_handicapped'] === 'yes') {
                // Generate a custom filename using the account number
                $handicapped = $validatedData['first_name'] ?: 'default';
                $handicappedFileName = 'handicapped_' . $handicapped . '.' . $request->file('handicapped_file')->getClientOriginalExtension();
                $filePath = $request->file('handicapped_file')->storeAs('Handicapped document', $handicappedFileName);
                $validatedData['handicapped_file_path'] = $filePath;

                $handicappedName = $request->file('handicapped_file')->getClientOriginalName();
                $validatedData['handicapped_doc_image_path'] = $handicappedName;

            }
            // Get the user ID from the request
            $user_id = $request->user()->id;
            $module = 'EmployeePersonalDetail'; // Define the module
            $action = $emp_per_id ? 'UPDATED' : 'ADDED'; // Determine the action
            if ($emp_per_id) {
                // Update existing record
                $employee = EmployeePersonalDetail::findOrFail($emp_per_id);
                $oldData = $employee->getAttributes(); // Get old data for tracking
                $employee->update($validatedData); // Update the employee record

                // Prepare details for tracking
                $details = [
                    'message' => 'Employee personal detail updated',
                    'employee_id' => $employee->emp_per_id,
                    'updated_by' => $user_id,
                    'old_data' => $oldData,
                    'new_data' => $validatedData,
                    'timestamp' => now()->toString(),
                ];

                // Log the update action in the Tracker model
                Tracker::create([
                    'action' => $action,
                    'model' => $module,
                    'record_id' => $employee->emp_per_id,
                    'user_id' => $user_id,
                    'details' => json_encode($details),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Redirect to employee details page after update
                return redirect()->route('employee-all-details', ['employee_id' => $employee->emp_per_id])
                                 ->with('success', 'Personal information updated successfully!');
            } else {
                // Create a new record
                $employee = EmployeePersonalDetail::create($validatedData);

                // Prepare details for tracking
                $details = [
                    'message' => 'Employee personal detail created',
                    'employee_id' => $employee->emp_per_id,
                    'created_by' => $user_id,
                    'new_data' => $validatedData,
                    'timestamp' => now()->toString(),
                ];

                // Log the create action in the Tracker model
                Tracker::create([
                    'action' => $action,
                    'model' => $module,
                    'record_id' => $employee->emp_per_id,
                    'user_id' => $user_id,
                    'details' => json_encode($details),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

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

        $user_id = $request->user()->id; // Get the user ID from the request
        $module = 'EmpContactInfo'; // Define the module
        $action = $con_id ? 'UPDATED' : 'ADDED'; // Determine the action

        try {
            if ($con_id) {
                // Update existing contact info
                $contact_data = EmpContactInfo::findOrFail($con_id);
                $oldData = $contact_data->getAttributes(); // Get old data for tracking
                $contact_data->update($validatedData);

                // Prepare details for tracking
                $details = [
                    'message' => 'Contact info updated',
                    'contact_id' => $contact_data->con_id,
                    'updated_by' => $user_id,
                    'old_data' => $oldData,
                    'new_data' => $validatedData,
                    'timestamp' => now()->toString(),
                ];

                // Log the update action in the Tracker model
                Tracker::create([
                    'action' => $action,
                    'model' => $module,
                    'record_id' => $contact_data->con_id,
                    'user_id' => $user_id,
                    'details' => json_encode($details),
                    // 'created_at' => now(), // Optional if using timestamps
                    // 'updated_at' => now(), // Optional if using timestamps
                ]);

                return redirect()->route('employee-all-details', ['employee_id' => $contact_data->emp_personal_details_id])
                                 ->with('success', 'Contact information updated successfully!');
            } else {
                // Create a new contact info
                $contact_data = EmpContactInfo::create($validatedData);

                // Prepare details for tracking
                $details = [
                    'message' => 'Contact info created',
                    'contact_id' => $contact_data->con_id,
                    'created_by' => $user_id,
                    'new_data' => $validatedData,
                    'timestamp' => now()->toString(),
                ];
                // Log the create action in the Tracker model
                Tracker::create([
                    'action' => $action,
                    'model' => $module,
                    'record_id' => $contact_data->con_id,
                    'user_id' => $user_id,
                    'details' => json_encode($details),
                    // 'created_at' => now(), // Optional if using timestamps
                    // 'updated_at' => now(), // Optional if using timestamps
                ]);
                return redirect()->route('employee-all-details', ['employee_id' => $contact_data->emp_personal_details_id])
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




//    public function storeAddress(Request $request, $addr_id = null)
// {
//     // Validate the incoming request data
//     $validatedData = $request->validate([
//         'current_city' => 'nullable|string|max:100',
//         'current_state' => 'nullable|string|max:100',
//         'current_zip_code' => 'nullable|string|max:6|min:6',
//         'current_country' => 'required|string|max:100',
//         'current_address_line1' => 'required|string|max:255',
//         'permanent_city' => 'nullable|string|max:100',
//         'permanent_state' => 'nullable|string|max:100',
//         'permanent_zip_code' => 'nullable|string|max:6|min:6',
//         'permanent_country' => 'required|string|max:100',
//         'permanent_address_line1' => 'required|string|max:255',
//         'emp_personal_details_id' => 'required|integer',
//     ]);

//     // Merge the Statutory state and city
//     $validatedData['current_state'] = $request->input('StatutoryStateSelect');
//     $validatedData['current_city'] = $request->input('StatutoryCitySelect');
//     $validatedData['permanent_state'] = $request->input('StatutoryStateSelect');
//     $validatedData['permanent_city'] = $request->input('StatutoryCitySelect');

//     // Log the merged data to ensure the correct values
//     \Log::info('Data to be saved:', $validatedData);

//     // Get the user ID for logging
//     $user_id = $request->user()->id;
//     $module = 'AddressDetail'; 
//     $action = $addr_id ? 'UPDATED' : 'ADDED'; 

//     try {
//         if ($addr_id) {
//             // Update existing address
//             $address_data = AddressDetail::findOrFail($addr_id);
//             $address_data->update($validatedData); // Update the address data

//             // Log the update action
//             Tracker::create([
//                 'action' => $action,
//                 'model' => $module,
//                 'record_id' => $address_data->address_id,
//                 'user_id' => $user_id,
//                 'details' => json_encode(['message' => 'Address details updated']),
//                 'created_at' => now(),
//                 'updated_at' => now(),
//             ]);

//             return redirect()->route('employee-all-details', ['employee_id' => $address_data->emp_personal_details_id])
//                              ->with('success', 'Address details updated successfully!');
//         } else {
//             // Create a new address record
//             $address_data = AddressDetail::create($validatedData);

//             // Log the creation action
//             Tracker::create([
//                 'action' => 'ADDED',
//                 'model' => $module,
//                 'record_id' => $address_data->address_id,
//                 'user_id' => $user_id,
//                 'details' => json_encode(['message' => 'Address details added']),
//                 'created_at' => now(),
//                 'updated_at' => now(),
//             ]);

//             return redirect()->route('employee-all-details', ['employee_id' => $address_data->emp_personal_details_id])
//                              ->with('success', 'Address details added successfully!');
//         }
//     } catch (\Exception $e) {
//         // Log the exception for debugging
//         \Log::error('Error saving address details:', ['exception' => $e]);

//         return redirect()->route('employee-all-details', ['employee_id' => $request->emp_personal_details_id])
//                          ->with('error', 'Error saving address details!');
//     }
// }



// public function storeAddress(Request $request, $addr_id = null)
// {
//     // Validate the incoming request data
//     $validatedData = $request->merge([
//         'state_id' => $states ? $state->id : null, // Assign the state ID
//         'city_id' => $cityes ? $city->id : null,    // Assign the city ID
//     ])->validate([
//         // Validate statutory address fields (current address)
//         'current_state' => 'nullable|exists:states,id',  // State ID for statutory address
//         'current_city' => 'nullable|exists:cityes,id',   // City ID for statutory address
//         'current_zip_code' => 'nullable|string|max:6|min:6',
//         'current_country' => 'required|string|max:100',
//         'current_address_line1' => 'required|string|max:255',
    
//         // Validate permanent address fields
//         'permanent_state' => 'nullable|exists:states,id', // State ID for permanent address (nullable)
//         'permanent_city' => 'nullable|exists:cityes,id',  // City ID for permanent address (nullable)
//         'permanent_zip_code' => 'nullable|string|max:6|min:6',
//         'permanent_country' => 'required|string|max:100',
//         'permanent_address_line1' => 'required|string|max:255',
    
//         // Employee ID must be passed
//         'emp_personal_details_id' => 'required|integer',
//     ]);
    
//   dd( $validatedData);
//     // Log the validated data
//     \Log::info('Validated data:', $validatedData);

//     // Ensure that state and city IDs are used directly
//     $validatedData['current_state'] = $request->input('current_state'); // State ID from dropdown
//     $validatedData['current_city'] = $request->input('current_city');   // City ID from dropdown
//     $validatedData['permanent_state'] = $request->input('permanent_state'); // State ID from dropdown
//     $validatedData['permanent_city'] = $request->input('permanent_city');   // City ID from dropdown

//     // Get the user ID for logging
//     $user_id = $request->user()->id;
//     $module = 'AddressDetail'; 
//     $action = $addr_id ? 'UPDATED' : 'ADDED'; 

//     try {
//         if ($addr_id) {
//             // Update existing address
//             $address_data = AddressDetail::findOrFail($addr_id);
//             $address_data->update($validatedData); // Update with IDs

//             // Log the update action
//             Tracker::create([
//                 'action' => $action,
//                 'model' => $module,
//                 'record_id' => $address_data->address_id,
//                 'user_id' => $user_id,
//                 'details' => json_encode(['message' => 'Address details updated']),
//                 'created_at' => now(),
//                 'updated_at' => now(),
//             ]);

//             return redirect()->route('employee-all-details', ['employee_id' => $address_data->emp_personal_details_id])
//                              ->with('success', 'Address details updated successfully!');
//         } else {
//             // Create a new address record
//             $address_data = AddressDetail::create($validatedData);

//             // Log the creation action
//             Tracker::create([
//                 'action' => 'ADDED',
//                 'model' => $module,
//                 'record_id' => $address_data->address_id,
//                 'user_id' => $user_id,
//                 'details' => json_encode(['message' => 'Address details added']),
//                 'created_at' => now(),
//                 'updated_at' => now(),
//             ]);

//             return redirect()->route('employee-all-details', ['employee_id' => $address_data->emp_personal_details_id])
//                              ->with('success', 'Address details added successfully!');
//         }
//     } catch (\Exception $e) {
//         // Log the exception for debugging
//         \Log::error('Error saving address details:', ['exception' => $e]);

//         return redirect()->route('employee-all-details', ['employee_id' => $request->emp_personal_details_id])
//                          ->with('error', 'Error saving address details!');
//     }
// }
public function storeAddress(Request $request, $addr_id = null)
{
    // Validate incoming data
    $validatedData = $request->validate([
        'current_city' => 'nullable|exists:cities,id',
        'current_state' => 'nullable|exists:states,id',
        'current_zip_code' => 'nullable|string|max:6|min:6',
        'current_country' => 'required|string|max:100',
        'current_address_line1' => 'required|string|max:255',
        'permanent_city' => 'nullable|exists:cities,id',
        'permanent_state' => 'nullable|exists:states,id',
        'permanent_zip_code' => 'nullable|string|max:6|min:6',
        'permanent_country' => 'required|string|max:100',
        'permanent_address_line1' => 'required|string|max:255',
        'emp_personal_details_id' => 'required|integer',
    ]);

    // Retrieve the state and city for current address
    $currentState = State::where('state_name', $request->StatutoryStateSelectCurrent)->first();
    // $currentCity = City::where('city_name', $request->StatutoryCitySelectCurrent)
    //             ->orWhere('alternate_city_name', $request->StatutoryCitySelectCurrent)
    //             ->first();
    $currentCity = City::where('city_name', $request->StatutoryCitySelectCurrent)
                         ->orWhere('alternate_city_name', $request->StatutoryCitySelectCurrent)
                         ->first();


    // Assign state and city IDs for the current address, even if pincode is different
    $validatedData['current_state'] = $currentState ? $currentState->id : null;
    $validatedData['current_city'] = $currentCity ? $currentCity->id : null;

    // Log the current state and city values for debugging
    Log::info('Current Address:', [
        'state' => $currentState ? $currentState->state_name : null,
        'city' => $currentCity ? $currentCity->city_name : null
    ]);

    // Retrieve the state and city for permanent address
    $permanentState = State::where('state_name', $request->StatutoryStateSelectPermanent)->first();
    // Retrieve the permanent city by checking both city_name and alternate_city_name
    $permanentCity = City::where('city_name', $request->StatutoryCitySelectPermanent)
                         ->orWhere('alternate_city_name', $request->StatutoryCitySelectPermanent)
                         ->first();

    // Log the permanent state and city for debugging
    Log::info('Permanent Address:', [
        'state' => $permanentState ? $permanentState->state_name : null,
        'city' => $permanentCity ? $permanentCity->city_name : null
    ]);

    // Assign state and city IDs for the permanent address
    $validatedData['permanent_state'] = $permanentState ? $permanentState->id : null;
    $validatedData['permanent_city'] = $permanentCity ? $permanentCity->id : null;

    // Log the final validated data
    Log::info('Validated Data:', $validatedData);

    // Get the user ID for logging
    $user_id = $request->user()->id;
    $module = 'AddressDetail';
    $action = $addr_id ? 'UPDATED' : 'ADDED';

    try {
        // If updating an address
        if ($addr_id) {
            // Update current address
            $currentAddress = AddressDetail::findOrFail($addr_id);
            $currentAddress->update($validatedData);

            // Update permanent address if available
            if ($request->has('permanent_address_id')) {
                $permanentAddress = AddressDetail::findOrFail($request->permanent_address_id);
                $permanentAddress->update($validatedData); // Update permanent address
            }

            // Log the update action
            Tracker::create([
                'action' => $action,
                'model' => $module,
                'record_id' => $currentAddress->address_id,
                'user_id' => $user_id,
                'details' => json_encode(['message' => 'Address details updated']),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->route('employee-all-details', ['employee_id' => $currentAddress->emp_personal_details_id])
                             ->with('success', 'Address details updated successfully!');
        } else {
            // Create new current address
            $currentAddress = AddressDetail::create($validatedData);

            // Create new permanent address if available
            if ($request->has('permanent_address_id')) {
                $permanentAddressData = $validatedData; // Use the same validated data for permanent address
                $permanentAddress = AddressDetail::create($permanentAddressData);
            }

            // Log the creation action for both addresses
            Tracker::create([
                'action' => 'ADDED',
                'model' => $module,
                'record_id' => $currentAddress->address_id,
                'user_id' => $user_id,
                'details' => json_encode(['message' => 'Address details added']),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->route('employee-all-details', ['employee_id' => $currentAddress->emp_personal_details_id])
                             ->with('success', 'Address details added successfully!');
        }
    } catch (\Exception $e) {
        // Log the exception for debugging
        \Log::error('Error saving address details:', ['exception' => $e]);

        return redirect()->route('employee-all-details', ['employee_id' => $request->emp_personal_details_id])
                         ->with('error', 'Error saving address details!');
    }
}

public function storeIdentityInfo(Request $request, $idef_id = null)
{
    $updateData = [
        'emp_personal_details_id' => $request->emp_personal_details_id,
    ];

    // Validate inputs based on whether files are being uploaded
    $validatedData = $request->validate([
        'aadhaar_card_number' => 'nullable|string|max:14|min:14',
        'pan_card_number' => 'nullable|string|max:10|min:10|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}/',
        'aadhaar_edit_file' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        'pan_edit_file' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        'emp_personal_details_id' => 'required|integer',
    ]);

    // Initialize file paths
    $validatedData['aadhaar_file_path'] = null;
    $validatedData['pan_file_path'] = null;

    try {
        // Handle Aadhaar file upload if it exists
        if ($request->hasFile('aadhaar_edit_file')) {
            $aadhaarNumber = $validatedData['aadhaar_card_number'];
            $aadhaarFilePattern = 'aadhaar_' . $aadhaarNumber . '.*'; // Match all extensions

            // Delete existing Aadhaar files
            $existingAadhaarFiles = glob(public_path('identity_documents/' . $aadhaarFilePattern));
            foreach ($existingAadhaarFiles as $file) {
                unlink($file); // Delete the existing file
            }

            // Upload the new Aadhaar file
            $aadhaarFileName = 'aadhaar_' . $aadhaarNumber . '.' . $request->file('aadhaar_edit_file')->getClientOriginalExtension();
            $aadhaarFilePath = $request->file('aadhaar_edit_file')->storeAs('identity_documents', $aadhaarFileName);
            $validatedData['aadhaar_file_path'] = $aadhaarFilePath;
            $updateData['aadhaar_card_number'] = $aadhaarNumber;

            $aadhaarOriginalName = $request->file('aadhaar_edit_file')->getClientOriginalName();
            $validatedData['adhar_image_path'] = $aadhaarOriginalName;
        }

        // Handle PAN file upload if it exists
        if ($request->hasFile('pan_edit_file')) {
            $panNumber = $validatedData['pan_card_number'];
            $panFilePattern = 'pan_' . $panNumber . '.*'; // Match all extensions

            // Delete existing PAN files
            $existingPanFiles = glob(public_path('identity_documents/' . $panFilePattern));
            foreach ($existingPanFiles as $file) {
                unlink($file); // Delete the existing file
            }

            // Upload the new PAN file
            $panFileName = 'pan_' . $panNumber . '.' . $request->file('pan_edit_file')->getClientOriginalExtension();
            $panFilePath = $request->file('pan_edit_file')->storeAs('identity_documents', $panFileName);
            $validatedData['pan_file_path'] = $panFilePath;
            $updateData['pan_card_number'] = $panNumber;

            $panOriginalName = $request->file('pan_edit_file')->getClientOriginalName();
            $validatedData['pdf_image_path'] = $panOriginalName;
        }

        // Update identity information
        if ($idef_id) {
            $identityInfo = IdentityInformation::findOrFail($idef_id);
            $identityInfo->update(array_merge($validatedData, [
                'aadhaar_card_number' => $validatedData['aadhaar_card_number'],
                'pan_card_number' => $validatedData['pan_card_number'],
            ]));
            Tracker::create([
                'action' => 'UPDATED',
                'model' => 'IdentityInformation',
                'record_id' => $identityInfo->idef_id,
                'user_id' => $request->user()->id,
                'details' => json_encode([
                    'message' => 'Identity information updated',
                    'employee_id' => $identityInfo->emp_personal_details_id,
                    'updated_by' => $request->user()->id,
                    'timestamp' => now()->toString(),
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            return redirect()->route('employee-all-details', ['employee_id' => $identityInfo->emp_personal_details_id])
                             ->with('success', 'Identity information updated successfully!');
        } else {
            $identityInfo = IdentityInformation::create($validatedData);
            Tracker::create([
                'action' => 'ADDED',
                'model' => 'IdentityInformation',
                'record_id' => $identityInfo->idef_id,
                'user_id' => $request->user()->id,
                'details' => json_encode([
                    'message' => 'Identity information added',
                    'employee_id' => $identityInfo->emp_personal_details_id,
                    'created_by' => $request->user()->id,
                    'timestamp' => now()->toString(),
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            return redirect()->route('employee-all-details', ['employee_id' => $identityInfo->emp_personal_details_id])
                             ->with('success', 'Identity information added successfully!');
        }
    } catch (QueryException $e) {
        if ($e->errorInfo[1] == 1062) {
            return redirect()->back()->withErrors($request->hasFile('pan_edit_file') ? ['aadhaar_file' => 'An entry with this PAN file already exists.'] : ['aadhaar_file' => 'An entry with this Adhar file already exists.']);
        }
        return redirect()->back()->withErrors(['error' => 'An unexpected error occurred: ' . $e->getMessage()]);
    } catch (\Exception $e) {
        return redirect()->back()->withErrors(['error' => 'An unexpected error occurred: ' . $e->getMessage()]);
    }
}

public function storeJobInfo(Request $request, $emp_company_job_id = null)
{

    // Start by validating the request data
    try {
        $validated = $request->merge([
            'company_id' => $request->input('companySelect'),
            'company_entity_id' => $request->input('entitySelect'),
            'company_branch_id' => $request->input('branchSelect'),

            'working_zone' => $request->input('workingZoneSelect'),
            'working_state' => $request->input('workingStateSelect'),
            'working_city' => $request->input('workingCitySelect'),

            'statutory_zone' => $request->input('StatutoryZoneSelect'),
            'statutory_state' => $request->input('StatutoryStateSelect'),
            'statutory_city' => $request->input('StatutoryCitySelect'),

        ])->validate([
            // Employee Personal Details
            'employee_personal_id' => 'required|integer',
            'employee_id' => [
                'required',
                'string',
                Rule::unique('emp_company_table', 'employee_id')
                    ->ignore($emp_company_job_id, 'emp_comapny_job_id'), // Ignore the current job ID during update
            ],
            'company_id' => 'required|integer',
            'company_entity_id' => 'required|integer',
            'company_branch_id' => 'required|integer',

            // Department and Role Information
            'department' => 'required|string|max:255',
            'grade' => 'required|string|max:255',
            'band' => 'required|string|max:255',
            'designation' => 'required|string|max:255',
            'reporting_manager_name' => 'nullable|string|max:255',
            'employment_type' => 'required|string|in:full_time,part_time,contract,internship',

            // Joining Dates
            'group_date_of_joining' => 'nullable|date',
            'entity_date_of_joining' => 'nullable|date',

            // Work Location Information
            'working_location_code' => 'nullable|string|max:255',
            'working_location_name' => 'nullable|string|max:255',
            'working_state' => 'nullable|string|max:255',
            'working_city' => 'required|string|max:255',
            'working_zone' => 'required|string|max:255',

            // Statutory Information (for locations)
            'statutory_state' => 'required|string|max:255',
            'statutory_city' => 'required|string|max:255',
            'statutory_location_code' => 'required|string|max:255',
            'statutory_location_name' => 'required|string|max:255',
            'statutory_zone' => 'nullable|string|max:255',

            // Contract Information (for part-time, contract, internship)
            'position_start_date' => 'nullable|date|required_if:employment_type,part_time,contract,internship',
            'position_end_date' => 'nullable|date|',

            'business_unit' => 'nullable|string|max:255',
        ]);

        // Handle ESIC and PF membership conditions
        if ($request->select_esic_member != 'yes') {
            $validated['esic_number'] = null;
        }

        if ($request->pf_member != 'yes') {
            $validated['pf_number'] = null;
            $validated['uan_number'] = null;
            $validated['pf_type'] = null;
        }

        // Set null contract dates for full-time employees
        if ($request->employment_type == 'full_time') {
            $validated['position_start_date'] = null;
            $validated['position_end_date'] = null;
        }


      // Begin a transaction to ensure data consistency
                DB::beginTransaction();
                try {
                    // Prepare the common data
                    $emp_company_table = [
                        'employee_id' => $request->input('employee_id'),
                        'employee_personal_id' => $request->input('employee_personal_id'),
                        'company_id' => $request->input('company_id'),
                        'company_entity_id' => $request->input('company_entity_id'),
                        'company_branch_id' => $request->input('company_branch_id'),
                    ];

                    // Check if the record exists and update or insert
                    $emp_company_tableID = DB::table('emp_company_table')
                        ->where('employee_personal_id', $emp_company_table['employee_personal_id'])
                        ->where('employee_id', $emp_company_table['employee_id'])
                        ->first();

                    if ($emp_company_tableID) {
                        // Update existing record
                        DB::table('emp_company_table')
                            ->where('emp_comapny_job_id', $emp_company_tableID->emp_comapny_job_id)
                            ->update($emp_company_table);

                        $SavedDataCompany = $emp_company_tableID->emp_comapny_job_id;
                    } else {
                        // Insert new record
                        $SavedDataCompany = DB::table('emp_company_table')->insertGetId($emp_company_table);
                    }

                    // Insert or update department/job-related data
                    $emp_jobs_dept_detail = [
                        'emp_comapny_job_id' => $SavedDataCompany,
                        'employee_personal_id' => $request->input('employee_personal_id'),
                        'department' => $request->input('department'),
                        'grade' => $request->input('grade'),
                        'band' => $request->input('band'),
                        'designation' => $request->input('designation'),
                        'business_unit' => $request->input('business_unit'),
                        'reporting_manager_name' => $request->input('reporting_manager_name'),
                        'employment_type' => $request->input('employment_type'),
                        'entity_date_of_joining' => $request->input('entity_date_of_joining'),
                        'group_date_of_joining' => $request->input('group_date_of_joining'),
                        'position_start_date' => $request->input('position_start_date'),
                        'position_end_date' => $request->input('position_end_date'),
                    ];

                    // Update or insert job and department data
                    DB::table('emp_jobs_dept_detail')->updateOrInsert(
                        ['emp_comapny_job_id' => $SavedDataCompany],
                        $emp_jobs_dept_detail
                    );

                    // Insert or update work location data
                    $emp_work_location = [
                        'emp_comapny_job_id' => $SavedDataCompany,
                        'employee_personal_id' => $request->input('employee_personal_id'),
                        'working_location_code' => $request->input('working_location_code'),
                        'working_location_name' => $request->input('working_location_name'),
                        'working_state' => $request->input('working_state'),
                        'working_city' => $request->input('working_city'),
                        'working_zone' => $request->input('working_zone'),
                        'statutory_location_code' => $request->input('statutory_location_code'),
                        'statutory_location_name' => $request->input('statutory_location_name'),
                        'statutory_state' => $request->input('statutory_state'),
                        'statutory_city' => $request->input('statutory_city'),
                        'statutory_zone' => $request->input('statutory_zone'),
                    ];

                    // Update or insert work location data
                    DB::table('emp_work_location')->updateOrInsert(
                        ['emp_comapny_job_id' => $SavedDataCompany],
                        $emp_work_location
                    );

                    // Commit the transaction if everything is successful
                    DB::commit();





                    // Return success response
                    return redirect()->route('employee-all-details', ['employee_id' => $request->employee_personal_id])
                        ->with('success', 'Job information ' . ($emp_company_job_id ? 'updated' : 'added') . ' successfully!');
                } catch (\Exception $e) {
                    // Rollback the transaction in case of an exception
                    DB::rollBack();
                    return response()->json(['error' => 'An error occurred while saving data: ' . $e->getMessage()], 500);
                }
            } catch (ValidationException $e) {
                // Handle validation errors
                return response()->json(['error' => $e->errors()], 422);
            }
        }



            public function storeBankInfo(Request $request, $bank_id = null)
        {
            // Validate incoming request data
            $validatedData = $request->validate([
                'bank_name' => 'required|string|max:100',
                'account_holder_name' => 'required|string|max:100',
                'bank_account_number' => 'required|string|max:18|min:10|unique:bank_detail,bank_account_number' . ($bank_id ? ',' . $bank_id . ',bank_id' : ''),
                'ifsc_code' => 'required|string|max:11|regex:/^[A-Z]{4}0[A-Z0-9]{6}$/',
                'bank_file' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
                'emp_personal_details_id' => 'required|integer',
            ]);

            $validatedData['bank_file_path'] = null;

            try {
                $fileExtension = null;
                if ($request->hasFile('bank_file')) {
                    // Generate a custom filename using the account number
                    $accountNumber = $validatedData['bank_account_number'] ?: 'default';
                    $bankFileName = 'bank_' . $accountNumber . '.' . $request->file('bank_file')->getClientOriginalExtension();
                    $bankFilePath = $request->file('bank_file')->storeAs('BankInfo', $bankFileName);
                    $validatedData['bank_file_path'] = $bankFilePath;

                    $bankOriginalName = $request->file('bank_file')->getClientOriginalName();
                    $validatedData['bank_doc_image_path'] = $bankOriginalName;
                }

                $user_id = $request->user()->id; // Get the user ID from the request
                $module = 'BankDetail'; // Define the module
                $action = $bank_id ? 'UPDATED' : 'ADDED'; // Determine the action

                if ($bank_id) {
                    // Update existing bank info
                    $bankDetail = BankDetail::findOrFail($bank_id);
                    $oldData = $bankDetail->getAttributes(); // Get old data for tracking
                    $bankDetail->update($validatedData);

                    // Prepare details for tracking
                    $details = [
                        'message' => 'Bank info updated',
                        'bank_id' => $bankDetail->bank_id,
                        'updated_by' => $user_id,
                        'old_data' => $oldData,
                        'new_data' => $validatedData,
                        'timestamp' => now()->toString(),
                    ];

                    // Log the update action in the Tracker model
                    Tracker::create([
                        'action' => $action,
                        'model' => $module,
                        'record_id' => $bankDetail->bank_id,
                        'user_id' => $user_id,
                        'details' => json_encode($details),
                        // 'created_at' => now(), // Optional if using timestamps
                        // 'updated_at' => now(), // Optional if using timestamps
                    ]);

                    return redirect()->route('employee-all-details', ['employee_id' => $bankDetail->emp_personal_details_id])
                                    ->with('success', 'Bank information updated successfully!');
                } else {
                    // Create new bank info
                    $bankDetail = BankDetail::create($validatedData);

                    // Prepare details for tracking
                    $details = [
                        'message' => 'Bank info created',
                        'bank_id' => $bankDetail->bank_id,
                        'created_by' => $user_id,
                        'new_data' => $validatedData,
                        'timestamp' => now()->toString(),
                    ];

                    // Log the create action in the Tracker model
                    Tracker::create([
                        'action' => $action,
                        'model' => $module,
                        'record_id' => $bankDetail->bank_id,
                        'user_id' => $user_id,
                        'details' => json_encode($details),
                        // 'created_at' => now(), // Optional if using timestamps
                        // 'updated_at' => now(), // Optional if using timestamps
                    ]);

                    return redirect()->route('employee-all-details', ['employee_id' => $bankDetail->emp_personal_details_id])
                                    ->with('success', 'Bank information added successfully!');
                }
            } catch (QueryException $e) {
                if ($e->errorInfo[1] == 1062) {
                    return redirect()->back()->withErrors(['bank_account_number' => 'This bank account number is already associated with another entry.']);
                }
                return redirect()->back()->withErrors(['error' => 'An unexpected error occurred: ' . $e->getMessage()]);
            } catch (\Exception $e) {
                return redirect()->back()->withErrors(['error' => 'An unexpected error occurred: ' . $e->getMessage()]);
            }
        }

            public function view()
            {
                $emp_personal_details = EmployeePersonalDetail::select(
                    'emp_job_detail.employee_id',
                    'employee_personal_details.emp_per_id',
                    'employee_personal_details.title',
                    'employee_personal_details.first_name',
                    'employee_personal_details.middle_name',
                    'employee_personal_details.last_name',
                    'emp_contact_info.mobile_number',
                    'emp_contact_info.personal_email',
                    'employee_personal_details.date_of_birth',
                    'company.company_name' // Select the company_name from the company table
                )
                ->leftJoin('emp_contact_info', 'employee_personal_details.emp_per_id', '=', 'emp_contact_info.emp_personal_details_id')
                ->leftJoin('emp_job_detail', 'employee_personal_details.emp_per_id', '=', 'emp_job_detail.emp_personal_details_id') // Join with emp_job_detail
                ->leftJoin('company', 'emp_job_detail.company_id', '=', 'company.company_id') // Join with company table to fetch company name
                ->where('employee_personal_details.is_active', 1)
                ->get();

                $userDetails = session('user_details');

                $data = [
                    'page' => 'employees.view_employee',
                    'emp_personal_details' => $emp_personal_details,
                    'userDetails' => $userDetails,
                ];

                return view('admin-main-view')->with($data);
            }


public function destroy(Request $request, string $employeeId)
{
    $user_id = $request->user()->id; // Get the authenticated user ID
    $action = 'DELETED';
    $module = 'Employee';

    // Step 1: Deactivate personal data
    $personalData = EmployeePersonalDetail::where('emp_per_id', $employeeId)->where('is_active', 1)->first();
    if ($personalData) {
        $personalData->update(['is_active' => 0]);

        Tracker::create([
            'action' => $action,
            'model' => 'EmployeePersonalDetail',
            'record_id' => $personalData->emp_per_id,
            'user_id' => $user_id,
            'details' => json_encode([
                'message' => 'Employee personal data deactivated',
                'employee_id' => $employeeId,
                'deactivated_by' => $user_id,
                'timestamp' => now()->toString(),
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // Step 2: Deactivate contact data
    $contactData = EmpContactInfo::where('emp_personal_details_id', $employeeId)->where('is_active', 1)->first();
    if ($contactData) {
        $contactData->update(['is_active' => 0]);

        Tracker::create([
            'action' => $action,
            'model' => 'EmpContactInfo',
            'record_id' => $contactData->con_id,
            'user_id' => $user_id,
            'details' => json_encode([
                'message' => 'Employee contact data deactivated',
                'employee_id' => $employeeId,
                'deactivated_by' => $user_id,
                'timestamp' => now()->toString(),
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // Step 3: Deactivate payment data
    $paymentData = BankDetail::where('emp_personal_details_id', $employeeId)->where('is_active', 1)->first();
    if ($paymentData) {
        $paymentData->update(['is_active' => 0]);

        Tracker::create([
            'action' => $action,
            'model' => 'BankDetail',
            'record_id' => $paymentData->bank_id,
            'user_id' => $user_id,
            'details' => json_encode([
                'message' => 'Employee bank data deactivated',
                'employee_id' => $employeeId,
                'deactivated_by' => $user_id,
                'timestamp' => now()->toString(),
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // Step 4: Deactivate identity information
    $identityData = IdentityInformation::where('emp_personal_details_id', $employeeId)->where('is_active', 1)->first();
    if ($identityData) {
        $identityData->update(['is_active' => 0]);

        Tracker::create([
            'action' => $action,
            'model' => 'IdentityInformation',
            'record_id' => $identityData->idef_id,
            'user_id' => $user_id,
            'details' => json_encode([
                'message' => 'Employee identity information deactivated',
                'employee_id' => $employeeId,
                'deactivated_by' => $user_id,
                'timestamp' => now()->toString(),
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // Step 5: Deactivate job details
    $jobData = EmpJobDetail::where('employee_id', $employeeId)->where('is_active', 1)->first();
    if ($jobData) {
        $jobData->update(['is_active' => 0]);

        Tracker::create([
            'action' => $action,
            'model' => 'EmpJobDetail',
            'record_id' => $jobData->job_id,
            'user_id' => $user_id,
            'details' => json_encode([
                'message' => 'Employee job details deactivated',
                'employee_id' => $employeeId,
                'deactivated_by' => $user_id,
                'timestamp' => now()->toString(),
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // Step 6: Deactivate address data
    $addressData = AddressDetail::where('emp_personal_details_id', $employeeId)->where('is_active', 1)->first();
    if ($addressData) {
        $addressData->update(['is_active' => 0]);

        Tracker::create([
            'action' => $action,
            'model' => 'AddressDetail',
            'record_id' => $addressData->address_id,
            'user_id' => $user_id,
            'details' => json_encode([
                'message' => 'Employee address data deactivated',
                'employee_id' => $employeeId,
                'deactivated_by' => $user_id,
                'timestamp' => now()->toString(),
            ]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    return redirect()->route('view-employee')->with('success', 'Employee and related data deactivated successfully.');
}


public function deleteEmployee($emp_per_id)
{
    try {
        // Find employee by ID
        $employee = EmployeePersonalDetail::findOrFail($emp_per_id); // Assuming the model is EmployeePersonalDetail

        // Check if employee is already inactive
        if ($employee->is_active == 0) {
            return response()->json([
                'success' => false,
                'message' => 'The employee is already inactive.'
            ], 400);
        }

        // Mark the employee as inactive
        $employee->is_active = 0;
        $employee->save();

        // Respond with success
        return response()->json([
            'success' => true,
            'message' => 'The employee has been marked as inactive successfully.'
        ]);
    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Employee not found.'
        ], 404);
    } catch (\Illuminate\Database\QueryException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Database error: ' . $e->getMessage()
        ], 500);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'An unexpected error occurred: ' . $e->getMessage()
        ], 500);
    }
}



public function storeEducationInfo(Request $request, $education_id = null)
            {
                // Validate incoming request data
                $validatedData = $request->validate([
                    'employee_personal_id' => 'required|integer|exists:employee_personal_details,emp_per_id',
                    'degree_name' => 'required|string|max:100',
                    'college_name' => 'required|string|max:100',
                    'branch_name' => 'required|string|max:100',
                    'degree_joining_date' => 'required|date',
                    'degree_ending_date' => 'nullable|date|after_or_equal:degree_joining_date',
                    'degree_status' => 'required|string|max:50|in:completed,pursuing',
                    'cgpa' => 'nullable|numeric|between:0,10',
                    'education_file' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
                ]);

                $validatedData['education_doc_path'] = null;

                try {
                    if ($request->degree_status != 'completed') {
                        $validatedData['degree_ending_date'] = null;
                    }

                    // Handle file upload
                    if ($request->hasFile('education_file')) {
                        $degreeName = $validatedData['degree_name'] ?: 'default';
                        $educationFileName = 'education_' . $degreeName . '.' . $request->file('education_file')->getClientOriginalExtension();
                        $educationFilePath = $request->file('education_file')->storeAs('Education_Document', $educationFileName);
                        $validatedData['education_doc_path'] = $educationFilePath;

                        $educationOriginalName = $request->file('education_file')->getClientOriginalName();
                        $validatedData['education_doc_image_path'] = $educationOriginalName;
                    }

                    $user_id = $request->user()->id; // Get the user ID
                    $module = 'EducationDetail'; // Define the module
                    $action = $education_id ? 'UPDATED' : 'ADDED'; // Determine the action

                    if ($education_id) {
                        // Update existing education info
                        $educationDetail = EducationDetail::findOrFail($education_id);
                        $oldData = $educationDetail->getAttributes(); // Get old data for tracking
                        $educationDetail->update($validatedData);

                        // Prepare details for tracking
                        $details = [
                            'message' => 'Education info updated',
                            'education_id' => $educationDetail->education_id,
                            'updated_by' => $user_id,
                            'old_data' => $oldData,
                            'new_data' => $validatedData,
                            'timestamp' => now()->toString(),
                        ];

                        // Log the update action in the Tracker model
                        Tracker::create([
                            'action' => $action,
                            'model' => $module,
                            'record_id' => $educationDetail->education_id,
                            'user_id' => $user_id,
                            'details' => json_encode($details),
                        ]);

                        return redirect()->route('employee-all-details', ['employee_id' => $educationDetail->employee_personal_id])
                                        ->with('success', 'Education information updated successfully!');
                    } else {
                        // Create new education info
                        $educationDetail = EducationDetail::create($validatedData);

                        // Prepare details for tracking
                        $details = [
                            'message' => 'Education info created',
                            'education_id' => $educationDetail->education_id,
                            'created_by' => $user_id,
                            'new_data' => $validatedData,
                            'timestamp' => now()->toString(),
                        ];

                        // Log the create action in the Tracker model
                        Tracker::create([
                            'action' => $action,
                            'model' => $module,
                            'record_id' => $educationDetail->education_id,
                            'user_id' => $user_id,
                            'details' => json_encode($details),
                        ]);

                        return redirect()->route('employee-all-details', ['employee_id' => $educationDetail->employee_personal_id])
                                        ->with('success', 'Education information added successfully!');
                    }
                } catch (QueryException $e) {
                    return redirect()->back()->withErrors(['error' => 'An unexpected database error occurred: ' . $e->getMessage()]);
                } catch (\Exception $e) {
                    return redirect()->back()->withErrors(['error' => 'An unexpected error occurred: ' . $e->getMessage()]);
                }
            }



 public function storeExperienceInfo(Request $request, $exp_id = null)
    {
   
        // Validate incoming request data
        $validatedData = $request->validate([
            'employee_personal_id' => 'required|integer|exists:employee_personal_details,emp_per_id',
            'company_name' => 'nullable|string|max:255',
            'job_title' => 'nullable|string|max:255',
            'date_of_joining' => 'nullable|date|before_or_equal:today',
            'date_of_relieving' => 'nullable|date|after_or_equal:date_of_joining',
            'pincode' => 'nullable|string|max:6',
            'state_id' => 'nullable|string|max:255',
            'city_id' => 'nullable|string|max:255',
            'exp_doc_path' => 'nullable|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ]);


        $validatedData['exp_doc_path'] = null;

        try {
            // Handle file upload if present
            if ($request->hasFile('exp_doc_path')) {
                // Generate a custom filename using the employee personal ID and company name
                $companyName = $validatedData['company_name'] ?: 'default';
                $experienceFileName = 'experience_' . $companyName . '.' . $request->file('exp_doc_path')->getClientOriginalExtension();
                $experienceFilePath = $request->file('exp_doc_path')->storeAs('ExperienceDocs', $experienceFileName);
                $validatedData['exp_doc_path'] = $experienceFilePath;
                $expOriginalName = $request->file('exp_doc_path')->getClientOriginalName();
                $validatedData['exp_doc_image_path'] = $expOriginalName;
            }

            $user_id = $request->user()->id; // Get the user ID
            $module = 'Empexperienedetails'; // Define the module
            $action = $exp_id ? 'UPDATED' : 'ADDED'; // Determine the action

            if ($exp_id) {
                // Update existing experience info
                $experienceDetail = Empexperienedetails::findOrFail($exp_id);
                $oldData = $experienceDetail->getAttributes(); // Get old data for tracking
                $experienceDetail->update($validatedData);

                // Prepare details for tracking
                $details = [
                    'message' => 'Experience info updated',
                    'exp_id' => $experienceDetail->exp_id,
                    'updated_by' => $user_id,
                    'old_data' => $oldData,
                    'new_data' => $validatedData,
                    'timestamp' => now()->toString(),
                ];

                // Log the update action in the Tracker model
                Tracker::create([
                    'action' => $action,
                    'model' => $module,
                    'record_id' => $experienceDetail->exp_id,
                    'user_id' => $user_id,
                    'details' => json_encode($details),
                ]);

                return redirect()->route('employee-all-details', ['employee_id' => $experienceDetail->employee_personal_id])
                                ->with('success', 'Experience information updated successfully!');
            } else {
                // Create new experience info
                $experienceDetail = Empexperienedetails::create($validatedData);

                // Prepare details for tracking
                $details = [
                    'message' => 'Experience info created',
                    'experience_id' => $experienceDetail->exp_id,
                    'created_by' => $user_id,
                    'new_data' => $validatedData,
                    'timestamp' => now()->toString(),
                ];

                // Log the create action in the Tracker model
                Tracker::create([
                    'action' => $action,
                    'model' => $module,
                    'record_id' => $experienceDetail->exp_id,
                    'user_id' => $user_id,
                    'details' => json_encode($details),
                ]);

                return redirect()->route('employee-all-details', ['employee_id' => $experienceDetail->employee_personal_id])
                                ->with('success', 'Experience information added successfully!');
            }
        } catch (QueryException $e) {
            return redirect()->back()->withErrors(['error' => 'An unexpected error occurred: ' . $e->getMessage()]);
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => 'An unexpected error occurred: ' . $e->getMessage()]);
        }
    }



}
