<?php

namespace App\Http\Controllers;

use App\Models\AttendanceRegister;
use App\Models\CompanyModel;
use App\Models\CompanyType;
use App\Models\Maternity_Benefit;
use Faker\Provider\ar_EG\Company;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Exports\MaternitySampleExcel;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ContentRegister;
use Carbon\Carbon;
use App\Exports\MismatchedEmployeeExport;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Exports\PaidMaternitySampleExcel;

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
        $data['modelPopFiles'] = [
            'Maternity.maternity_uploadFile_pop_up'
        ];
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();
        $state = $request->input('state');
        $branchSelect = $request->input('branch');
        
        $query = DB::table('maternity_benefit')
            ->select(
                'maternity_benefit.*',
                'emp_company_table.employee_id',
                'emp_company_table.company_branch_id',
                'company_branch.branch_name',
                'attendance_register.emp_details',
                'company_branch.branch_prefix',
                'states.state_name' // Include state name
            )
            ->leftJoin('emp_company_table', 'maternity_benefit.employee_id', '=', 'emp_company_table.emp_comapny_job_id')
            ->leftJoin('company_branch', 'maternity_benefit.branch_entity_id', '=', 'company_branch.branch_entity_id')
            ->leftJoin('attendance_register', 'maternity_benefit.employee_id', '=', 'attendance_register.employee_id')
            ->leftJoin('states', 'company_branch.branch_state_id', '=', 'states.id') // Corrected alias reference
    
            ->where('maternity_benefit.is_active', 1)
            ->groupBy('emp_company_table.employee_id'); // Ensure unique employee_id
            if (!empty($branchSelect)) {
                $query->where('maternity_benefit.branch_entity_id', $branchSelect);
            }
        
            if (!empty($state)) {
                $query->where('company_branch.branch_state_id', $state);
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
            'branch_code' => 'required|string',
            'women_died_date' => 'nullable|date',
            'maternity_start_date' => 'required|date',
            'maternity_end_date' => 'required|date',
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
            'pre_natal_confinement_date' => 'nullable|date',
          'post_natal_confinement_date' => 'nullable|date',
          'leave_sanctioned_date' => 'nullable|date',
          'leave_rejected_date' => 'nullable|date',
          'leave_compensation_paid' => 'nullable|integer',
            'benefit_amount_paid'=> 'nullable|integer',
            'subsequent_amount_paid'=> 'nullable|integer',
            'bonus_paid'=>'nullable|integer',
            'wages_paid_sec_10'=>'nullable|integer',
            'wages_paid_sec_9'=>'nullable|integer', ]);
       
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
        
    public function storepaidorupdate(Request $request, $maternity_id = null)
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
            'illness_start_date' => 'nullable|date',
            'illness_end_date' => 'nullable|date',
            'confinement_start_date' => 'nullable|date',
            'confinement_end_date' => 'nullable|date',
            'miscarriage_start_date' => 'nullable|date',
            'miscarriage_end_date' => 'nullable|date',
            'miscarriage_leave_sanctioned_date' => 'nullable|date',
            'miscarriage_leave_rejected_date' => 'nullable|date',
            'miscarriage_leave_compensation_paid' => 'nullable|integer',
            'confinement_leave_sanctioned_date' => 'nullable|date',
            'illness_leave_compensation_paid' => 'nullable|integer',
            'confinement_leave_rejected_date' => 'nullable|date',
            'illness_leave_rejected_date' => 'nullable|date',
            'confinement_leave_compensation_paid' => 'nullable|integer',
            'illness_leave_sanctioned_date'=> 'nullable|date',
        ]);
    
        // Check if an existing record for the same employee_id exists
        $maternity = Maternity_Benefit::where('employee_id', $request->input('employee_id'))->first();
    
        if ($maternity) {
            // Update the existing maternity record
            $maternity->update($validated);
            $message = 'Maternity record updated successfully!';
        } else {
            // If no record exists for the given employee_id, return an error message
            return redirect()->back()->with('error', 'No maternity record found for this employee.');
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



    public function uploadMaternityFile(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:csv,xlsx,xls|max:2048',
        'companySelect' => 'required',
        'entitySelect' => 'required',
        'branchSelect' => 'required',
    ]);

    // Extract company, entity, and branch from the form
    $companyId = $request->input('companySelect');
    $entityId = $request->input('entitySelect');
    $branchId = $request->input('branchSelect');

    // Check if the file is uploaded
    if (!$request->hasFile('file')) {
        return back()->with('error', 'No file selected.');
    }

    // Get the uploaded file and its details
    $file = $request->file('file');
    $fileName = $file->getClientOriginalName();
    $extension = $file->getClientOriginalExtension();

    // Store the uploaded file
    $filePath = $file->storeAs('uploads', $fileName, 'public');
    $fullPath = storage_path('app/public/uploads/' . $fileName);

    // Load the Excel file into an array
    $rows = Excel::toArray([], $file);
    $sheet = $rows[0] ?? []; // Assuming single sheet
    
    // Validate sheet content
    if (count($sheet) < 2) {
        return back()->with('error', 'The file must contain a header row and at least one data row.');
    }
    
    // Extract headers (First row)
    $headers = array_map('trim', $sheet[0]);     
     // Filter date and non-date columns
     $dateColumnsExcel = array_filter($headers, fn($header) => preg_match('/^\d{2}-\d{2}-\d{4}$/', $header));
     $nonDateColumnsExcel = array_diff($headers, $dateColumnsExcel);
     
     // Merge headers: non-date first, followed by date columns
     $totalHeaders = array_merge($nonDateColumnsExcel, $dateColumnsExcel);

        $contentRegisterValues = [];
        $contentRegister = ContentRegister::where('page_name', 'maternity-benefit')
            ->where('is_active', '1')
            ->first();

        if ($contentRegister) {
            // Convert model to array and store values
            foreach ($contentRegister->toArray() as $key => $value) {
                $contentRegisterValues[] = $value;
            }
        }
        
        $decodedContents = [];
        
        // Decode JSON content and store in the array
        foreach ($contentRegisterValues as $content) {
            $decodedContent = json_decode($content, true);
            $decodedContents[] = $decodedContent;
        }

        $decodedOneContents = [];
        
        // Process the third entry from decoded contents (assuming it's a multidimensional array)
        foreach ($decodedContents[2] as $contentOne) {
            $decodedOneContents[] = $contentOne;
        }

        $decodedContentsValues = [];
        $decodedHeaders = [];
        
        // Loop through the decoded content and extract headers and values
        foreach ($decodedOneContents as $index => $value) {
            if ($index === 0) {
                $decodedHeaders = array_keys($value); // Get the headers (keys)
            }
            $decodedContentsValues[] = $value; // Store the entire row of values
        }
          

        // Separate keys and values for better handling
        $separatedKeys = [];
        $separatedValues = [];
        
        foreach ($decodedContentsValues as $entry) {
            $separatedKeys[] = array_keys($entry);   // Get the keys (headers)
            $separatedValues[] = array_values($entry); // Get the values for that entry
        }
        
        // Ensure decoded headers are not empty
        if (empty($decodedHeaders)) {
            return back()->with('error', 'No headers found in the sample file.');
        }
        
        // Check for mismatched columns between the Excel data and the decoded content
        $mismatchedColumns = array_diff($nonDateColumnsExcel, $decodedHeaders);
        $mismatchedColumns = array_filter($mismatchedColumns, function($value) {
            return !empty($value);
        });

        if ($mismatchedColumns) {
            return back()->with('error', 'Invalid header format. Mismatched columns: ' . implode(',', $mismatchedColumns));
        }

              // Fetch employee details from the database
              $employees = DB::table('emp_company_table as ec')
              ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
              ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
              ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
              ->join('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')
              ->where([
                  ['ec.company_id', $companyId],
                  ['ec.company_entity_id', $entityId],
                  ['ec.company_branch_id', $branchId],
              ])
              ->select(
                  'ec.emp_comapny_job_id',
                  'ec.employee_id',
                  'ec.company_branch_id',
                  'cb.branch_name',
              )
              ->get()
              ->keyBy('employee_id');
              if ($employees->isEmpty()) {
              return back()->with('error', 'No employees found for Branch.');
              }     
    

    try {
        $processedEmployeeIds = [];
        $duplicateEmployeeIds = [];
        $notFoundEmployees = [];
        $comparisonResults = [];

    foreach (array_slice($sheet, 1) as $row) {
        $rowData = array_combine($headers, $row);
        $employeeId = $rowData['EMPLOYEE_ID'] ?? null;
        $status = 'EmployeeNotFound';

        if ($employeeId) {
            if (in_array($employeeId, $processedEmployeeIds)) {
                $duplicateEmployeeIds[] = $employeeId;
                continue;
            }
            $processedEmployeeIds[] = $employeeId;
        }

        if ($employeeId && isset($employees[$employeeId])) {
            $employee = $employees[$employeeId];
            $status = 'EmployeeFound';
            $comparisonResults[] = array_merge($rowData, ['emp_company_job_id' => $employee->emp_comapny_job_id, 'status' => $status]);
        } else {
            $comparisonResults[] = array_merge($rowData, ['status' => $status]);
            $notFoundEmployees[] = $employeeId ?? 'Unknown';
        }
    }

    if (!empty($duplicateEmployeeIds) || !empty($notFoundEmployees)) {
        $combinedResults = array_merge(
            array_map(fn($id) => ['EMPLOYEE_ID' => $id, 'status' => 'Duplicate'], $duplicateEmployeeIds),
            array_map(fn($id) => ['EMPLOYEE_ID' => $id, 'status' => 'EmployeeNotFound'], $notFoundEmployees)
        );
        session()->flash('error', 'Duplicate or missing employees found.');
        return Excel::download(new MismatchedEmployeeExport($combinedResults), 'mismatched_employees.xlsx');
    }
                            
            
            $maternity_details = [
                'employee_id' => $employees[$rowData['EMPLOYEE_ID']]->emp_comapny_job_id ?? null,
                'company_id' => $companyId,
                'company_entity_id' => $entityId,
                'branch_entity_id' => $branchId,
            ];
            
            $dateFields = [
                'MATERNITY_START_DATE' => 'maternity_start_date',
                'MATERNITY_END_DATE' => 'maternity_end_date',
                'DISCHARGE_DATE' => 'discharge_date',
                'WOMEN_NOTICE_DATE' => 'women_notice_date',
                'CHILD_BIRTH_DATE' => 'child_birth_date',
                'PROOF_OF_DELIVERY_DATE' => 'proof_of_delivery_date',
                'PROOF_ILLNESS_DATE' => 'proof_illness_date',
                'MATERNITY_BENEFIT_PAID_DATE' => 'maternit_benefit_paid_date',
                'SUBSEQUENT_PAYMENT_DATE' => 'subsequent_payment_date',
                'BONUS_DATE' => 'bonus_date',
                'WAGES_PAID_DATE' => 'wages_paid_date',
                'LEAVE_GRANTED_DATE' => 'leave_granted_date',
                'PREGNANCY_PROOF_DATE' => 'pregnancy_proof_date',
                'DATE_OF_LEAVE_GRANTED' => 'date_of_leave_granted',
            ];
            
            foreach ($dateFields as $excelColumn => $arrayKey) {
                if (!empty($rowData[$excelColumn])) {
                    if (is_numeric($rowData[$excelColumn])) {
                        // Excel stores dates as numbers, convert them properly
                        $maternity_details[$arrayKey] = Date::excelToDateTimeObject($rowData[$excelColumn])->format('Y-m-d');
                    } else {
                        // Try parsing as a string date
                        $maternity_details[$arrayKey] = Carbon::parse($rowData[$excelColumn])->format('Y-m-d');
                    }
                } else {
                    $maternity_details[$arrayKey] = null;
                }
            }
            
            // Non-date fields
            $maternity_details['nominated_person_name'] = $rowData['NOMINATED_PERSON_NAME'] ?? null;
            $maternity_details['join_benefit_one_name'] = $rowData['IF_WOMEN_DIES_MATERNITY_BENEFIT_PAID_TO_PERSON_ONE'] ?? null;
            $maternity_details['maternity_remarks'] = $rowData['MATERNITY_REMARKS'] ?? null;
            $maternity_details['join_benefit_two_name'] = $rowData['IF_WOMEN_DIES_MATERNITY_BENEFIT_PAID_TO_PERSON_TWO'] ?? null;
            
            foreach ($maternity_details as $key => $value) {
                if (strpos($key, 'date') !== false && !is_null($value)) {
                    $maternity_details[$key] = Carbon::parse($value)->format('Y-m-d');
                }
            }
            
            // Check if record exists and update, otherwise insert
            DB::table('maternity_benefit')->insert($maternity_details);

            
        

        // Redirect with success message
        return redirect()->back()->with('success', 'File uploaded and processed successfully.');

    } catch (\Exception $e) {
        Log::error('Error during processing: ' . $e->getMessage());
        return redirect()->back()->withErrors(['error' => 'An unexpected error occurred. Please try again later.']);
    }

}
    
    public function downloadMaternitySample()
    {
        return Excel::download(new MaternitySampleExcel, 'sample_maternity_format.xlsx');
    }

    public function downloadMaternityPaidSample()
    {
        return Excel::download(new PaidMaternitySampleExcel, 'sample_maternity_paid_format.xlsx');
    }

    public function uploadMaternityPaidFile(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:csv,xlsx,xls|max:2048',
        'companySelect' => 'required',
        'entitySelect' => 'required',
        'branchSelect' => 'required',
    ]);

    // Extract company, entity, and branch from the form
    $companyId = $request->input('companySelect');
    $entityId = $request->input('entitySelect');
    $branchId = $request->input('branchSelect');

    // Check if the file is uploaded
    if (!$request->hasFile('file')) {
        return back()->with('error', 'No file selected.');
    }

    // Get the uploaded file and its details
    $file = $request->file('file');
    $fileName = $file->getClientOriginalName();
    $extension = $file->getClientOriginalExtension();

    // Store the uploaded file
    $filePath = $file->storeAs('uploads', $fileName, 'public');
    $fullPath = storage_path('app/public/uploads/' . $fileName);

    // Load the Excel file into an array
    $rows = Excel::toArray([], $file);
    $sheet = $rows[0] ?? []; // Assuming single sheet
    
    // Validate sheet content
    if (count($sheet) < 2) {
        return back()->with('error', 'The file must contain a header row and at least one data row.');
    }
    
    // Extract headers (First row)
    $headers = array_map('trim', $sheet[0]);     
     // Filter date and non-date columns
     $dateColumnsExcel = array_filter($headers, fn($header) => preg_match('/^\d{2}-\d{2}-\d{4}$/', $header));
     $nonDateColumnsExcel = array_diff($headers, $dateColumnsExcel);
     
     // Merge headers: non-date first, followed by date columns
     $totalHeaders = array_merge($nonDateColumnsExcel, $dateColumnsExcel);

        $contentRegisterValues = [];
        $contentRegister = ContentRegister::where('page_name', 'maternity-benefit-paid')
            ->where('is_active', '1')
            ->first();

        if ($contentRegister) {
            // Convert model to array and store values
            foreach ($contentRegister->toArray() as $key => $value) {
                $contentRegisterValues[] = $value;
            }
        }
        
        $decodedContents = [];
        
        // Decode JSON content and store in the array
        foreach ($contentRegisterValues as $content) {
            $decodedContent = json_decode($content, true);
            $decodedContents[] = $decodedContent;
        }

        $decodedOneContents = [];
        
        // Process the third entry from decoded contents (assuming it's a multidimensional array)
        foreach ($decodedContents[2] as $contentOne) {
            $decodedOneContents[] = $contentOne;
        }

        $decodedContentsValues = [];
        $decodedHeaders = [];
        
        // Loop through the decoded content and extract headers and values
        foreach ($decodedOneContents as $index => $value) {
            if ($index === 0) {
                $decodedHeaders = array_keys($value); // Get the headers (keys)
            }
            $decodedContentsValues[] = $value; // Store the entire row of values
        }
          

        // Separate keys and values for better handling
        $separatedKeys = [];
        $separatedValues = [];
        
        foreach ($decodedContentsValues as $entry) {
            $separatedKeys[] = array_keys($entry);   // Get the keys (headers)
            $separatedValues[] = array_values($entry); // Get the values for that entry
        }
        
        // Ensure decoded headers are not empty
        if (empty($decodedHeaders)) {
            return back()->with('error', 'No headers found in the sample file.');
        }
        
        // Check for mismatched columns between the Excel data and the decoded content
        $mismatchedColumns = array_diff($nonDateColumnsExcel, $decodedHeaders);
        $mismatchedColumns = array_filter($mismatchedColumns, function($value) {
            return !empty($value);
        });

        if ($mismatchedColumns) {
            return back()->with('error', 'Invalid header format. Mismatched columns: ' . implode(',', $mismatchedColumns));
        }

              // Fetch employee details from the database
              $employees = DB::table('emp_company_table as ec')
              ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
              ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
              ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
              ->join('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')
              ->where([
                  ['ec.company_id', $companyId],
                  ['ec.company_entity_id', $entityId],
                  ['ec.company_branch_id', $branchId],
              ])
              ->select(
                  'ec.emp_comapny_job_id',
                  'ec.employee_id',
                  'ec.company_branch_id',
                  'cb.branch_name',
              )
              ->get()
              ->keyBy('employee_id');
              if ($employees->isEmpty()) {
              return back()->with('error', 'No employees found for Branch.');
              }     
    

    try {
        $processedEmployeeIds = [];
        $duplicateEmployeeIds = [];
        $notFoundEmployees = [];
        $comparisonResults = [];

    foreach (array_slice($sheet, 1) as $row) {
        $rowData = array_combine($headers, $row);
        $employeeId = $rowData['EMPLOYEE_ID'] ?? null;
        $status = 'EmployeeNotFound';

        if ($employeeId) {
            if (in_array($employeeId, $processedEmployeeIds)) {
                $duplicateEmployeeIds[] = $employeeId;
                continue;
            }
            $processedEmployeeIds[] = $employeeId;
        }

        if ($employeeId && isset($employees[$employeeId])) {
            $employee = $employees[$employeeId];
            $status = 'EmployeeFound';
            $comparisonResults[] = array_merge($rowData, ['emp_company_job_id' => $employee->emp_comapny_job_id, 'status' => $status]);
        } else {
            $comparisonResults[] = array_merge($rowData, ['status' => $status]);
            $notFoundEmployees[] = $employeeId ?? 'Unknown';
        }
    }

    if (!empty($duplicateEmployeeIds) || !empty($notFoundEmployees)) {
        $combinedResults = array_merge(
            array_map(fn($id) => ['EMPLOYEE_ID' => $id, 'status' => 'Duplicate'], $duplicateEmployeeIds),
            array_map(fn($id) => ['EMPLOYEE_ID' => $id, 'status' => 'EmployeeNotFound'], $notFoundEmployees)
        );
        session()->flash('error', 'Duplicate or missing employees found.');
        return Excel::download(new MismatchedEmployeeExport($combinedResults), 'mismatched_employees.xlsx');
    }
            
            $dateFields = [
                
                    'CONFINEMENT_START_DATE' => 'confinement_start_date',
                    'CONFINEMENT_END_DATE' => 'confinement_end_date',
                    'MISCARRIAGE_START_DATE' => 'miscarriage_start_date',
                    'MISCARRIAGE_END_DATE' => 'miscarriage_end_date',
                    'ILLNESS_START_DATE' => 'illness_start_date',
                    'ILLNESS_END_DATE' => 'illness_end_date',
                ];
          
            
            foreach ($dateFields as $excelColumn => $arrayKey) {
                if (!empty($rowData[$excelColumn])) {
                    if (is_numeric($rowData[$excelColumn])) {
                        // Excel stores dates as numbers, convert them properly
                        $maternity_details[$arrayKey] = Date::excelToDateTimeObject($rowData[$excelColumn])->format('Y-m-d');
                    } else {
                        // Try parsing as a string date
                        $maternity_details[$arrayKey] = Carbon::parse($rowData[$excelColumn])->format('Y-m-d');
                    }
                } else {
                    $maternity_details[$arrayKey] = null;
                }
            }
          
            foreach ($maternity_details as $key => $value) {
                if (strpos($key, 'date') !== false && !is_null($value)) {
                    $maternity_details[$key] = Carbon::parse($value)->format('Y-m-d');
                }
            }
            
            $maternity = DB::table('maternity_benefit')
                ->where('employee_id', $employees[$rowData['EMPLOYEE_ID']]->emp_comapny_job_id ?? null)
                ->first();
            if ($maternity) {
                // Update existing record
                DB::table('maternity_benefit')
                    ->where('employee_id', $maternity->employee_id)
                    ->update($maternity_details);
            } else {
                // Insert new record
                DB::table('maternity_benefit')->insert($maternity_details);
            }

        // Redirect with success message
        return redirect()->back()->with('success', 'File uploaded and processed successfully.');

    } catch (\Exception $e) {
        Log::error('Error during processing: ' . $e->getMessage());
        return redirect()->back()->withErrors(['error' => 'An unexpected error occurred. Please try again later.']);
    }

}
    

}

