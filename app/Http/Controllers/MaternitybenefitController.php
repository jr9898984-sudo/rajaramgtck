<?php

namespace App\Http\Controllers;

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
        // Start building the query for maternity records
        $query = Maternity_Benefit::select(
                'maternity_benefit.*',
                'emp_company_table.employee_id',
                'emp_company_table.company_branch_id',
                'company_branch.branch_name'  // Add branch_name to the select statement
            )
            ->leftJoin('emp_company_table', 'maternity_benefit.employee_id', '=', 'emp_company_table.emp_comapny_job_id')
            ->leftJoin('company_branch', 'maternity_benefit.branch_entity_id', '=', 'company_branch.branch_entity_id') // Join the company_branch table
            ->where('maternity_benefit.is_active', 1);
    
        // Execute the query and get the maternity data
        $data['maternity'] = $query->get(); // This returns a collection of Maternity_Benefit instances
        
        // Set the page for the view
        $data['page'] = "Maternity.maternity_benefit_list";
    
        // Pass the data to the view
        return view('admin-main-view', $data);  // <-- Pass $data array directly to the view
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

