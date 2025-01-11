<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRegister;
use App\Models\CompanyModel;
use App\Models\CompanyType;
use App\Models\Maternity_Benefit;
use Faker\Provider\ar_EG\Company;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class MaternitybenefitController extends Controller
{
    //
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
    
    // public function index(){
    //     $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

    //     $data['page'] = "Maternity.maternity_benefit_list";
    //     return view('admin-main-view')->with($data);
    // }
    
    public function index(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    
        // Start building the query for maternity records
        $query = Maternity_Benefit::select(
            'maternity_benefit.*',
            'emp_company_table.employee_id',
            'emp_company_table.company_branch_id',
            'company_branch.branch_name'
        )
        ->leftJoin('emp_company_table', 'maternity_benefit.employee_id', '=', 'emp_company_table.emp_comapny_job_id')
        ->leftJoin('company_branch', 'maternity_benefit.branch_entity_id', '=', 'company_branch.branch_entity_id')
        ->where('maternity_benefit.is_active', 1);
    
        // Apply filters based on request inputs
        if ($request->filled('company_id')) {
            $query->where('emp_company_table.company_id', $request->input('company_id'));
        }
    
        if ($request->filled('company_entity_id')) {
            $query->where('maternity_benefit.company_entity_id', $request->input('company_entity_id'));
        }
    
        if ($request->filled('branch_entity_id')) {
            $query->where('maternity_benefit.branch_entity_id', $request->input('branch_entity_id'));
        }
    
        if ($request->filled('employee_id')) {
            $query->where('maternity_benefit.employee_id', $request->input('employee_id'));
        }
    
        if ($request->filled('payroll_month')) {
            $monthYear = explode('-', $request->input('payroll_month')); // Split the input into year and month
            if (count($monthYear) === 2) {
                $query->whereYear('maternity_benefit.maternity_start_date', $monthYear[0])
                      ->whereMonth('maternity_benefit.maternity_start_date', $monthYear[1]);
            }
        }
    
        // Execute the query and get the maternity data
        $maternityData = $query->get();
    
        // Now check the attendance register for "ML" in the emp_details JSON
        $maternityData->each(function ($maternity) {
            // Get the employee ID and maternity start date
            $employeeId = $maternity->employee_id;
            $maternityStartDate = $maternity->maternity_start_date;
    
            // Check the attendance register for the employee and compare dates
            $attendanceRecord = AttendanceRegister::where('employee_id', $employeeId)
                                                  ->whereDate('monthly_start_date', '=', $maternityStartDate)
                                                  ->first();
    
            if ($attendanceRecord) {
                // Decode the emp_details JSON
                $empDetails = json_decode($attendanceRecord->emp_details, true);
    
                // Check if JSON decoding was successful
                if ($empDetails === null) {
                    $maternity->ml_error = "Failed to decode emp_details for Employee ID {$employeeId}.";
                    return;
                }
    
                // Check if "ML" is present in the emp_details JSON for any date
                $hasML = false;
                foreach ($empDetails as $date => $value) {
                    if ($value === 'ML') {
                        $hasML = true;
                        break;
                    }
                }
    
                if (!$hasML) {
                    // If "ML" is not found, set an error message
                    $maternity->ml_error = "For Employee ID {$employeeId}, Maternity Leave (ML) is not present for the given dates.";
                } else {
                    // If "ML" is found, no error
                    $maternity->ml_error = null;
                }
            } else {
                // If no matching attendance record is found, set an error message
                $maternity->ml_error = "No attendance record found for Employee ID {$employeeId} with the matching maternity start date.";
            }
        });
    
        // Set the page for the view
        $data['maternity'] = $maternityData;
        $data['page'] = "Maternity.maternity_benefit_list";
    
        // Pass the data to the view
        return view('admin-main-view', $data);
    }
    
    

    
    // public function create(Request $request)
    // {
    //     $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    //     $maternity_id = $request->query('maternity_id');

    //     if ($maternity_id) {
    //         $query = Maternity_Benefit::select(
    //             'maternity_benefit.*',
    //             'emp_company_table.*'
    //         )
    //         ->leftJoin('emp_company_table', 'maternity_benefit.employee_id', '=', 'emp_company_table.emp_comapny_job_id')
    //         ->where('emp_attendance_records.emp_attendance_record_id', $maternity_id);
        
    //         $data['maternity'] = $query->first(); // Fetch a single record
    //         $data['edit'] = true; 
    //     } else {
    //         $data['edit'] = false; 
    //     }
    //    $data['page'] = "Maternity.add_maternity_benefit";
    // return view('admin-main-view')->with($data);
    // }
    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $maternity_id = $request->query('maternity_id');
    
        if ($maternity_id) {
            $query = Maternity_Benefit::select(
                'maternity_benefit.*',
                'emp_company_table.*'
            )
            ->leftJoin('emp_company_table', 'maternity_benefit.employee_id', '=', 'emp_company_table.emp_comapny_job_id')
            ->where('maternity_benefit.maternity_id', $maternity_id); // Use maternity_id instead of id
    
            $data['maternity'] = $query->first(); // Fetch the record or null
            $data['edit'] = true;
        } else {
            $data['maternity'] = null; // Default to null if no maternity_id is provided
            $data['edit'] = false;
        }
    
        $data['page'] = "Maternity.add_maternity_benefit";
        return view('admin-main-view')->with($data);
    }
    
    


    public function getEmployeesByBranch(Request $request)
    {
        $branchId = $request->branch_id;
    
        // Ensure you're getting the branchId
        if (!$branchId) {
            return response()->json(['error' => 'Branch ID is required'], 400);
        }
    
        // Fetch employees based on branch_id
        $employees = DB::table('emp_company_table')
            ->where('company_branch_id', $branchId)
            ->get(['emp_comapny_job_id', 'employee_id']);
    dd($employees);
        if ($employees->isEmpty()) {
            return response()->json(['error' => 'No employees found for the given branch'], 404);
        }
    
        return response()->json($employees);
    }
       
    public function storeOrUpdate(Request $request, $maternity_id = null)
    {
        // Merge additional fields into the request
        $validated = $request->merge([
            'company_id' => $request->input('companySelect'),
            'company_entity_id' => $request->input('entitySelect'),
            'branch_entity_id' => $request->input('branchSelect'),
        ])->validate([
            'employee_id' => 'required',
            'company_id' => 'required',
            'company_entity_id' => 'required',
            'branch_entity_id' => 'required',
            'maternity_start_date' => 'required|date',
            'maternity_end_date' => 'required|date',
            'days_of_laid_off' => 'required|integer',
            'days_of_not_employed' => 'required|integer',
            'discharge_date' => 'nullable|date',
            'women_notice_date' => 'nullable|date',
            'child_birth_date' => 'nullable|date',
            'proof_of_delivery_date' => 'nullable|date',
            'proof_illness_date' => 'nullable|date',
            'maternit_benefit_paid_date' => 'nullable|date',
            'subsequent_payment_date' => 'nullable|date',
            'bonus_date' => 'nullable|date',
            'wages_paid_date' => 'nullable|date',
            'leave_granted_date' => 'nullable|date',
            'nominated_person_name' => 'nullable|string',
            'join_benefit_one_name' => 'nullable|string',
            'maternity_remarks' => 'nullable|string',
            'join_benefit_two_name' => 'nullable|string',
            'pregnancy_proof_date' => 'nullable|date',
            'date_of_leave_granted' => 'nullable|date',
        ]);
    
        if ($maternity_id) {
            // Update the maternity record if maternity_id is provided
            $maternity = Maternity_Benefit::findOrFail($maternity_id);  // Ensure this is fetching a single record
            $maternity->update($validated);
            $message = 'Maternity updated successfully!';
        } else {
            // Create a new maternity record if maternity_id is not provided
            Maternity_Benefit::create($validated);
            $message = 'Maternity created successfully!';
        }
    
        return redirect()->route('maternity-form.index')->with('success', $message);
    }
        
    
    public function destroy($maternity)
    {
        try {
            // Find the leave policy by ID
            $maternity = Maternity_Benefit::findOrFail($maternity);
    
            // Check if the policy is already inactive
            if ($maternity->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('maternity-form.index')->with('success', 'The maternity is already inactive.');
            }
    
            // Mark the leave policy as inactive
            $maternity->is_active = 0;
            $maternity->save();
    
            // Redirect to the leave policies index with a success message
            return redirect()->route('maternity-form.index')->with('success', 'The maternity record has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('maternity-form.index')->with('error', 'maternity record not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('maternity-form.index')->with('error', 'Database error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('maternity-form.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }
        
       
//   public function maternitydetails($maternityId)
// {
//     $data['userDetails'] = session('user_details');

//     // Set the view page for maternity details
//     $data['page'] = "Maternity.maternity_view_all"; // Use this to specify the maternity Blade file dynamically

//     // Retrieve maternity details with related company entity and branch data using appropriate joins
//     $data['maternity'] = Maternity_Benefit::select(
//             'maternity_benefit.*',
//             'company_entity.entity_name', // Get entity name from company_entity
//             'company_branch.branch_name', // Get branch name from company_branch
//             'company.company_name' // Get company name from the company table
//         )
//         ->leftJoin('company_entity', 'maternity_benefit.company_entity_id', '=', 'company_entity.company_entity_id') // Join with company_entity
//         ->leftJoin('company', 'maternity_benefit.company_id', '=', 'company.company_id') // Join with company table to get company name
//         ->leftJoin('company_branch', 'maternity_benefit.company_branch_id', '=', 'company_branch.branch_entity_id') // Join with company_branch
//         ->where('maternity_benefit.maternity_id', $maternityId)
//         ->first();

//     // Check if the record was found
//     if (!$data['maternity']) {
//         return redirect()->back()->withErrors(['Maternity benefit record not found.']);
//     }

//     // Prepare additional data
//     $data['companyData'] = $data['maternity']->company_name ?? 'N/A'; // Company name from company table
//     $data['entityData'] = $data['maternity']->entity_name ?? 'N/A'; // Entity name from company_entity table
//     $data['branchData'] = $data['maternity']->branch_name ?? 'N/A'; // Branch name from company_branch table

//     // Render the view with the prepared data
//     return view('admin-main-view')->with($data);
// }


// public function maternitydetails($maternityId)
// {
//     $data['userDetails'] = session('user_details');

//     // Set the view page for maternity details
//     $data['page'] = "Maternity.maternity_view_all"; // Use this to specify the maternity Blade file dynamically

//     // Retrieve maternity details along with related company, company entity, and branch entity data using Eloquent relationships
//     $data['maternity'] = Maternity_Benefit::with(['company', 'companyEntity', 'branchEntity'])
//         ->where('maternity_id', $maternityId)
//         ->first();

//     // Check if the record was found
//     if (!$data['maternity']) {
//         return redirect()->back()->withErrors(['Maternity benefit record not found.']);
//     }

//     // Prepare company data
//     $data['companyName'] = $data['maternity']->company->company_name ?? 'N/A'; // Company name from the company relationship
//     $data['companyEntityName'] = $data['maternity']->companyEntity->entity_name ?? 'N/A'; // Entity name from companyEntity relationship
//     $data['branchEntityName'] = $data['maternity']->branchEntity->branch_name ?? 'N/A'; // Branch name from branchEntity relationship

//     // Render the view with the prepared data
//     return view('admin-main-view')->with($data);
// }

public function maternitydetails($maternityId)
{
    $data['userDetails'] = session('user_details');
    $data['page'] = "Maternity.maternity_view_all";

    // Retrieve maternity details along with related company, company entity, and branch entity data
    $data['maternity'] = Maternity_Benefit::with(['company', 'companyEntity', 'branchEntity'])
        ->where('maternity_id', $maternityId)
        ->first();
    

    if (!$data['maternity']) {
        return redirect()->back()->withErrors(['Maternity benefit record not found.']);
    }

    // Assign the values
    $data['companyName'] = $data['maternity']->company->company_name ?? 'N/A';
    $data['companyEntityName'] = $data['maternity']->companyEntity->entity_name ?? 'N/A';
    $data['branchEntityName'] = $data['maternity']->branchEntity->branch_name ?? 'N/A';
//  dd(  $data['branchEntityName']);
    return view('admin-main-view')->with($data);
}

    }

