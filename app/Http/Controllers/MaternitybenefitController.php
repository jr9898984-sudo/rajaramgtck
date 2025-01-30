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
   
    public function index(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $query = DB::table('maternity_benefit')
             ->select(
                'maternity_benefit.*',
             'emp_company_table.employee_id',
                'emp_company_table.company_branch_id',
                'company_branch.branch_name',
                 'attendance_register.emp_details'
             )
            ->leftJoin('emp_company_table', 'maternity_benefit.employee_id', '=', 'emp_company_table.emp_comapny_job_id')
             ->leftJoin('company_branch', 'maternity_benefit.branch_entity_id', '=', 'company_branch.branch_entity_id')
             ->leftJoin('attendance_register', 'maternity_benefit.employee_id', '=', 'attendance_register.employee_id')
            ->where('maternity_benefit.is_active', 1); // Select employee name along with suspension data
        if ($request->filled('branch')) {
            $query->where('maternity_benefit.branch_entity_id', $request->get('branch'));
        }
        $data['maternity'] = $query->get();
        
        $data['page'] = "Maternity.maternity_benefit_list";
        return view('admin-main-view')->with($data);
    }
   
    

    
   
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
    public function maternitypaid(Request $request)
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
 
        $data['page'] = "Maternity.add_maternity_benefit_paid";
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
        ->join('employee_personal_details', 'emp_company_table.employee_personal_id', '=', 'employee_personal_details.emp_per_id')
        ->where('emp_company_table.company_branch_id', $branchId)
        ->where('employee_personal_details.gender', 'female') // Assuming gender is stored as 'Female'
        ->get(['emp_company_table.emp_comapny_job_id', 'emp_company_table.employee_id']);
    
   
        if ($employees->isEmpty()) {
            return response()->json(['error' => 'No employees found for the given branch'], 404);
        }
    
        return response()->json($employees);
    }
       
    public function storeOrUpdate(Request $request, $maternity_id = null)
    {
       
        // Merge additional fields into the request
        $validated = $request->merge([
            'company_id' => $request->input('company'),
            'company_entity_id' => $request->input('entity'),
            'branch_entity_id' => $request->input('branch'),
        ])->validate([
            'employee_id' => 'required',
            'company_id' => 'required',
            'company_entity_id' => 'required',
            'branch_entity_id' => 'required',
            'maternity_start_date' => 'nullable|date',
            'maternity_end_date' => 'nullable|date',
            'days_of_laid_off' => 'nullable|integer',
            'days_of_not_employed' => 'nullable|integer',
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
        public function storepaidorupdate(Request $request)
        {
            // Validate only the required fields and the fields that need updating
            $validated = $request->validate([
                'employee_id' => 'required',
                'confinement_start_date' => 'required|date',
                'confinement_end_date' => 'required|date',
                'miscarriage_start_date' => 'required|date',
                'miscarriage_end_date' => 'required|date',
                'illness_start_date' => 'required|date',
                'illness_end_date' => 'required|date',
            ]);

            // Merge additional fields into the request
            $validatedData = array_merge($validated, [
                'company_id' => $request->input('company'),
                'company_entity_id' => $request->input('entity'),
                'branch_entity_id' => $request->input('branch'),
            ]);

            // Check if the employee's maternity record already exists
            $maternity = Maternity_Benefit::where('employee_id', $request->employee_id)->first();

            if ($maternity) {
                // Update only the specified fields if the maternity record exists
                $maternity->update([
                    'confinement_start_date' => $validatedData['confinement_start_date'],
                    'confinement_end_date' => $validatedData['confinement_end_date'],
                    'miscarriage_start_date' => $validatedData['miscarriage_start_date'],
                    'miscarriage_end_date' => $validatedData['miscarriage_end_date'],
                    'illness_start_date' => $validatedData['illness_start_date'],
                    'illness_end_date' => $validatedData['illness_end_date'],
                ]);
                $message = 'Maternity details updated successfully!';
            } else {
                // No action is taken if the record doesn't exist. You can add an optional message here if needed
                $message = 'No existing maternity record found for this employee!';
            }

            // Redirect with a success message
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
        
    public function maternitydetails($maternityId)
    {
        $data['userDetails'] = session('user_details');
        $data['page'] = "Maternity.maternity_view_all";
    
        // Retrieve maternity details along with related company, company entity, branch entity data and employee ID
        $data['maternity'] = Maternity_Benefit::with(['company', 'companyEntity', 'branchEntity'])
            ->leftJoin('emp_company_table', 'maternity_benefit.employee_id', '=', 'emp_company_table.emp_comapny_job_id') // Join with emp_company_table
            ->where('maternity_id', $maternityId)
            ->first();
    
        if (!$data['maternity']) {
            return redirect()->back()->withErrors(['Maternity benefit record not found.']);
        }
    
        // Assign the values
        $data['companyName'] = $data['maternity']->company->company_name ?? 'N/A';
        $data['companyEntityName'] = $data['maternity']->companyEntity->entity_name ?? 'N/A';
        $data['branchEntityName'] = $data['maternity']->branchEntity->branch_name ?? 'N/A';
        $data['employeeId'] = $data['maternity']->emp_company_table->employee_id ?? 'N/A'; // Access employee ID from emp_company_table
    
        return view('admin-main-view')->with($data);
    }
    
    

}

