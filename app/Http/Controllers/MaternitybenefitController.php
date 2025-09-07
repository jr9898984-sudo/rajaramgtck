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
use App\Http\Controllers\UploadNotificationController;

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
    // Load modal popup
    $data['modelPopFiles'] = [
        'Maternity.maternity_uploadFile_pop_up'
    ];

    // Get company hierarchy and state data
    $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
    $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

    // Get filters
    $state = $request->input('state');
    $branchSelect = $request->input('branch');

    // Build base query
    $query = DB::table('maternity_benefit as mb')
        ->leftJoin('emp_company_table as emp', 'mb.employee_id', '=', 'emp.employee_personal_id')
        ->leftJoin('employee_personal_details as epd', 'emp.employee_personal_id', '=', 'epd.emp_per_id')
        ->leftJoin('company_branch as cb', 'mb.branch_entity_id', '=', 'cb.branch_entity_id')
        ->leftJoin('states as s', 'cb.branch_state_id', '=', 's.id')
        ->leftJoin('monthly_attendance_records as mar', function ($join) {
            $join->on('mb.employee_id', '=', 'mar.employee_id')
                 ->on('mb.branch_entity_id', '=', 'mar.branch_entity_id');
        })
        ->where('mb.is_active', 1);

    // Apply filters
    if (!empty($branchSelect)) {
        $query->where('mb.branch_entity_id', $branchSelect);
    }

    if (!empty($state)) {
        $query->where('cb.branch_state_id', $state);
    }

    // Select columns with attendance subqueries
    $query->select(
        'mb.*',
        'emp.employee_id',
        DB::raw("CONCAT(IFNULL(epd.first_name, ''), ' ', IFNULL(epd.middle_name, ''), ' ', IFNULL(epd.last_name, '')) as full_name"),
        'cb.branch_name',
        'cb.branch_prefix',
        's.state_name',

        // Latest attendance date
        DB::raw("(
            SELECT dar.attendance_date
            FROM daily_attendance_register dar
            WHERE dar.employee_id = mb.employee_id
            ORDER BY dar.attendance_date DESC
            LIMIT 1
        ) as attendance_date"),

        // Latest attendance status
        DB::raw("(
            SELECT dar.attendance_status
            FROM daily_attendance_register dar
            WHERE dar.employee_id = mb.employee_id
            ORDER BY dar.attendance_date DESC
            LIMIT 1
        ) as attendance_status")
    );

    // Fetch results
    $allMaternity = $query->get();

    // Remove duplicate employee_id records
    $data['maternity'] = $allMaternity->unique('employee_id')->values();

    // Set view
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
            ->leftJoin('emp_company_table', 'maternity_benefit.employee_id', '=', 'emp_company_table.employee_personal_id')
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
            ->leftJoin('emp_company_table', 'maternity_benefit.employee_id', '=', 'emp_company_table.employee_personal_id')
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
        ->get(['emp_company_table.employee_personal_id', 'emp_company_table.employee_id']);
        
   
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
            ->leftJoin('emp_company_table', 'maternity_benefit.employee_id', '=', 'emp_company_table.employee_personal_id') // Join with emp_company_table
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
        // Validate incoming request
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:2048',
            'companySelect' => 'required',
            'entitySelect' => 'required',
            'branchSelect' => 'required',
        ]);
    
        $companyId = $request->input('companySelect');
        $entityId = $request->input('entitySelect');
        $branchId = $request->input('branchSelect');
    
        // Check if file is uploaded
        if (!$request->hasFile('file')) {
            return back()->with('error', 'No file selected.');
        }
    
        // Handle file upload
        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $filePath = $file->storeAs('uploads', $fileName, 'public');
    
        // Parse the file using Excel
        $rows = Excel::toArray([], $file);
        $sheet = $rows[0] ?? [];
    
        // Remove empty rows
        $sheet = array_filter($sheet, fn($row) => collect($row)->filter()->isNotEmpty());
    
        // Validate that the file contains a header and data rows
        if (count($sheet) < 2) {
            return back()->with('error', 'The file must contain a header row and at least one data row.');
        }
    
        // Extract and clean headers
        $headers = array_filter(array_map('trim', $sheet[0]), fn($header) => $header !== '');
    
        // Fetch content register details
        $contentRegister = ContentRegister::select('header_details')
            ->where('page_name', 'maternity-benefit')
            ->where('is_active', 1)
            ->first();
    
        if (!$contentRegister) {
            return back()->withErrors(['error' => 'Content register not found or inactive.']);
        }
    
        // Check if the Excel headers match expected database headers
        $databaseHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);
        if (array_diff($databaseHeaders, $headers) || array_diff($headers, $databaseHeaders)) {
            return back()->withErrors(['error' => 'Excel headers do not match expected format.']);
        }
    
        // Format data from the rows
        $formattedData = [];
        foreach (array_slice($sheet, 1) as $row) {
            $row = array_map(fn($value) => trim((string) $value), array_slice($row, 0, count($headers)));
            $formattedData[] = array_combine($headers, $row);
        }
    
        // Fetch employees based on selected company, entity, and branch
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
            ->select('ec.employee_personal_id', 'ec.employee_id', 'ec.company_branch_id', 'cb.branch_name')
            ->get()
            ->keyBy('employee_id');
    
        if ($employees->isEmpty()) {
            return back()->with('error', 'No employees found for Branch.');
        }
    
        // Initialize result arrays for logging errors and processing employees
        $processedEmployeeIds = [];
        $duplicateEmployeeIds = [];
        $notFoundEmployees = [];
        $comparisonResults = [];
    
        // Loop through formatted data and compare with employees
        foreach ($formattedData as $rowData) {
            $employeeId = $rowData['EMPLOYEE_ID'] ?? null;
            $status = 'EmployeeNotFound';
    
            // Check for duplicate employee IDs
            if ($employeeId && in_array($employeeId, $processedEmployeeIds)) {
                $duplicateEmployeeIds[] = $employeeId;
                continue;
            }
    
            if ($employeeId) {
                $processedEmployeeIds[] = $employeeId;
            }
    
            // Check if the employee exists
            if ($employeeId && isset($employees[$employeeId])) {
                $employee = $employees[$employeeId];
                $status = 'EmployeeFound';
                $comparisonResults[] = array_merge($rowData, ['employee_personal_id' => $employee->employee_personal_id, 'status' => $status]);
            } else {
                $comparisonResults[] = array_merge($rowData, ['status' => $status]);
                $notFoundEmployees[] = $employeeId ?? 'Unknown';
            }
        }
    
        // Save valid data to database
        foreach ($comparisonResults as $rowData) {
            if ($rowData['status'] !== 'EmployeeFound') {
                continue;
            }
    
            // Prepare maternity benefit details for insertion
            $maternity_details = [
                'employee_id' => $employees[$rowData['EMPLOYEE_ID']]->employee_personal_id ?? null,
                'company_id' => $companyId,
                'company_entity_id' => $entityId,
                'branch_entity_id' => $branchId,
                'nominated_person_name' => $rowData['NOMINATED_PERSON_NAME'] ?? null,
                'join_benefit_one_name' => $rowData['IF_WOMEN_DIES_MATERNITY_BENEFIT_PAID_TO_PERSON_ONE'] ?? null,
                'join_benefit_two_name' => $rowData['IF_WOMEN_DIES_MATERNITY_BENEFIT_PAID_TO_PERSON_TWO'] ?? null,
                'maternity_remarks' => $rowData['MATERNITY_REMARKS'] ?? null,
            ];
    
            // Map date fields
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
    
            foreach ($dateFields as $excelColumn => $dbColumn) {
                $value = $rowData[$excelColumn] ?? null;
                if ($value) {
                    $maternity_details[$dbColumn] = is_numeric($value)
                        ? Date::excelToDateTimeObject($value)->format('Y-m-d')
                        : Carbon::parse($value)->format('Y-m-d');
                } else {
                    $maternity_details[$dbColumn] = null;
                }
            }
    
            // Insert maternity benefit details
            Maternity_Benefit::create($maternity_details);
        }
    
        // Filter results with errors (e.g., employee not found, duplicates)
        $filteredResults = array_filter($comparisonResults, fn($r) => in_array($r['status'], ['DuplicateEmployeeFound', 'EmployeeNotFound']));
    
        // If there are errors, prepare data for export
        if (!empty($filteredResults)) {
            $exportData = array_merge(
                [['S.No', 'EMPLOYEE_ID', 'Status']],
                array_map(fn($r, $i) => [$i + 1, $r['EMPLOYEE_ID'] ?? 'N/A', $r['status']], array_values($filteredResults), array_keys($filteredResults))
            );
    
            session()->put('exportData', $exportData);
    
            return back()->with([
                'success' => 'Data successfully inserted for matched employees only.',
                'danger'  => 'We found some missed, duplicate, and mismatched employees.',
            ]);
        }
    
        // Success message if everything is processed correctly
        return redirect()->back()->with('success', 'File uploaded and processed successfully.');
    }
          
        

public function processUpload($filePath, $formData, $userId)
{
    $fileName = basename($filePath); // gets "1754121447_AFPL.xlsx"

        // Build the real full path
        $fullPath = public_path('storage/new_common_uploads/' . $fileName);

        if (!file_exists($fullPath)) {
            throw new \Exception("File not found at: $fullPath");
        }

    // Step 1: Read Excel file
    $allSheetsData = Excel::toArray([], $fullPath);
    $rawData = collect($allSheetsData)->flatten(1)->toArray();

    // Step 2: Simulate request for form data
    $request = Request::create('', 'POST', [
        'file'          => $rawData,
        'companySelect' => $formData['companySelect'],
        'entitySelect'  => $formData['entitySelect'],
        'branchSelect'  => $formData['branchSelect'],
        'date_range'    => $formData['date_range'],
    ]);

    // Extract values
    $companyId = $request->input('companySelect');
    $entityId  = $request->input('entitySelect');
    $branchId  = $request->input('branchSelect');
    $fileRows  = $request->input('file');

    // Step 3: Validate Excel headers
    $headers = array_filter(array_map('trim', $fileRows[0]), fn($header) => $header !== '');

    $contentRegister = ContentRegister::where('page_name', 'maternity-benefit')
        ->where('is_active', 1)
        ->select('header_details')
        ->first();

    if (!$contentRegister) {
        return back()->withErrors(['error' => 'Content register not found or inactive.']);
    }

    $expectedHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);
    if (array_diff($expectedHeaders, $headers) || array_diff($headers, $expectedHeaders)) {
        return back()->withErrors(['error' => 'Excel headers do not match expected format.']);
    }

    // Step 4: Format the Excel rows into associative arrays
    $formattedData = collect(array_slice($fileRows, 1))
        ->map(fn($row) => array_combine($headers, array_map('trim', array_slice($row, 0, count($headers)))))
        ->filter(fn($row) => collect($row)->filter()->isNotEmpty())
        ->values()
        ->toArray();

    // Step 5: Get eligible female employees
    $employees = DB::table('emp_company_table as ec')
        ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
        ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
        ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
        ->join('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')
        ->where([
            ['ec.company_id', $companyId],
            ['ec.company_entity_id', $entityId],
            ['ec.company_branch_id', $branchId],
            ['ep.gender', 'Female'],
        ])
        ->select('ec.employee_personal_id', 'ec.employee_id', 'ec.company_branch_id', 'cb.branch_name','cb.branch_state_id')
        ->get()
        ->keyBy('employee_id');

    if ($employees->isEmpty()) {
        return back()->with('error', 'No female employees found for selected branch.');
    }
        // Step 6: Initialize tracking arrays
        $processedEmployeeIds = [];
        $duplicateEmployeeIds = [];
        $notFoundEmployees = [];
        $comparisonResults = [];

        // Step 7: Match Excel data with employee records
        foreach ($formattedData as $row) {
            $employeeId = $row['EMPLOYEE_ID'] ?? null;

            if (!$employeeId) {
                $comparisonResults[] = array_merge($row, ['status' => 'MissingData']);
                continue;
            }

            if (in_array($employeeId, $processedEmployeeIds)) {
                $duplicateEmployeeIds[] = $employeeId;
                $comparisonResults[] = array_merge($row, ['status' => 'DuplicateEmployeeFound']);
                continue;
            }

            $processedEmployeeIds[] = $employeeId;

            if (isset($employees[$employeeId])) {
                $comparisonResults[] = array_merge($row, [
                    'employee_personal_id' => $employees[$employeeId]->employee_personal_id,
                    'status' => 'EmployeeFound',
                ]);
            } else {
                $notFoundEmployees[] = $employeeId;
                $comparisonResults[] = array_merge($row, ['status' => 'EmployeeNotFound']);
            }
        }

    // Step 8: Save valid rows to maternity table
    $dateFieldsMap = [
        'MATERNITY_START_DATE'          => 'maternity_start_date',
        'MATERNITY_END_DATE'            => 'maternity_end_date',
        'DISCHARGE_DATE'                => 'discharge_date',
        'WOMEN_NOTICE_DATE'             => 'women_notice_date',
        'CHILD_BIRTH_DATE'              => 'child_birth_date',
        'PROOF_OF_DELIVERY_DATE'        => 'proof_of_delivery_date',
        'PROOF_ILLNESS_DATE'            => 'proof_illness_date',
        'MATERNITY_BENEFIT_PAID_DATE'   => 'maternit_benefit_paid_date',
        'SUBSEQUENT_PAYMENT_DATE'       => 'subsequent_payment_date',
        'BONUS_DATE'                    => 'bonus_date',
        'WAGES_PAID_DATE'               => 'wages_paid_date',
        'LEAVE_GRANTED_DATE'            => 'leave_granted_date',
        'PREGNANCY_PROOF_DATE'          => 'pregnancy_proof_date',
        'DATE_OF_LEAVE_GRANTED'         => 'date_of_leave_granted',
    ];

   $insertCount = 0;
    $updateCount = 0;

    foreach ($comparisonResults as $row) {
        if ($row['status'] !== 'EmployeeFound') continue;

        $employeeCompanyJobId = $employees[$row['EMPLOYEE_ID']]->employee_personal_id;

        $details = [
            'employee_id'          => $employeeCompanyJobId,
            'company_id'           => $companyId,
            'company_entity_id'    => $entityId,
            'branch_entity_id'     => $branchId,
            'nominated_person_name'=> $row['NOMINATED_PERSON_NAME'] ?? null,
            'join_benefit_one_name'=> $row['IF_WOMEN_DIES_MATERNITY_BENEFIT_PAID_TO_PERSON_ONE'] ?? null,
            'join_benefit_two_name'=> $row['IF_WOMEN_DIES_MATERNITY_BENEFIT_PAID_TO_PERSON_TWO'] ?? null,
            'maternity_remarks'    => $row['MATERNITY_REMARKS'] ?? null,
        ];

        foreach ($dateFieldsMap as $excelCol => $dbCol) {
            $value = $row[$excelCol] ?? null;
            $details[$dbCol] = $value
                ? (is_numeric($value)
                    ? Date::excelToDateTimeObject($value)->format('Y-m-d')
                    : Carbon::parse($value)->format('Y-m-d'))
                : null;
        }

        // Use unique key combination to determine existing record
        $matchConditions = [
            'employee_id' => $employeeCompanyJobId,
            'company_id' => $companyId,
            'company_entity_id' => $entityId,
            'branch_entity_id' => $branchId,
        ];

        // Try update or insert
        $existing = DB::table('maternity_benefit')->where($matchConditions)->first();

        if ($existing) {
            DB::table('maternity_benefit')->where($matchConditions)->update($details);
            $updateCount++;
        } else {
            DB::table('maternity_benefit')->insert(array_merge($matchConditions, $details));
            $insertCount++;
        }
    
     $MATERNITY_START_DATE = $details['maternity_start_date'] ?? null;
        $branch_state_id = $employees[$row['EMPLOYEE_ID']]->branch_state_id ?? null;

        if ($MATERNITY_START_DATE && isset($row['EMPLOYEE_ID'])) {

            $existingPdf = DB::table('pdf_registrations')
                ->where('branch_id', $branchId)
                ->where('formdate', $MATERNITY_START_DATE)
                ->where('employee_id', $row['EMPLOYEE_ID'])
                ->where('state_id', $branch_state_id)
                ->first();
        $yearOnlyDate = $MATERNITY_START_DATE 
            ? Carbon::parse($MATERNITY_START_DATE)->format('Y') . '-00-00' 
            : null;
            $data = [
                'branch_id'   => $branchId,
                'formtype'    => 'maternity',
                'formdate'    => $yearOnlyDate,
                'employee_id' => $row['EMPLOYEE_ID'],
                'state_id'    => $branch_state_id,
            ];

            if ($existingPdf) {
                $data['update_record_date'] = Carbon::now()->toDateString();
                DB::table('pdf_registrations')
                    ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
                    ->update($data);
            } else {
                $data['insert_record_date'] = Carbon::now()->toDateString();
                DB::table('pdf_registrations')->insert($data);
            }
        }

    }

      $notification = new UploadNotificationController();
        $notification->sendNotificationWithReport(
            $comparisonResults,
            $insertCount,
            $updateCount,
            $userId,
            "MaternityBenfit Register",
            $companyId,
            $entityId,
            $branchId
        );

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
    // Validate the incoming request
    $request->validate([
        'file' => 'required|mimes:csv,xlsx,xls|max:2048',
        'companyNames' => 'required',
        'entityNames' => 'required',
        'branchNames' => 'required',
    ]);

    // Retrieve input data from the request
    $companyId = $request->input('companyNames');
    $entityId = $request->input('entityNames');
    $branchId = $request->input('branchNames');

    // Process the uploaded file
    $file = $request->file('file');
    $fileName = $file->getClientOriginalName();
    $filePath = $file->storeAs('uploads', $fileName, 'public');

    // Read the data from the uploaded file using Excel
    $rows = Excel::toArray([], $file);
    $sheet = $rows[0] ?? [];

    // Filter out empty rows
    $sheet = array_filter($sheet, fn($row) => collect($row)->filter()->isNotEmpty());

    // Ensure the sheet contains data (header + at least one data row)
    if (count($sheet) < 2) {
        return back()->with('error', 'The file must contain a header row and at least one data row.');
    }

    // Extract and sanitize the header row
    $headers = array_filter(array_map('trim', $sheet[0]), fn($h) => $h !== '');

    // Retrieve the expected headers from the database
    $contentRegister = ContentRegister::where('page_name', 'maternity-benefit-paid')
        ->where('is_active', 1)
        ->first();

    if (!$contentRegister) {
        return back()->withErrors(['error' => 'Content register not found or inactive.']);
    }

    // Get the expected header details from the content register
    $databaseHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);
    
    // Check if the uploaded headers match the expected headers
    if (array_diff($databaseHeaders, $headers) || array_diff($headers, $databaseHeaders)) {
        return back()->withErrors(['error' => 'Excel headers do not match expected format.']);
    }

    // Format the data rows into a standardized array
    $formattedData = [];
    foreach (array_slice($sheet, 1) as $row) {
        $row = array_map(fn($val) => trim((string)$val), array_slice($row, 0, count($headers)));
        $formattedData[] = array_combine($headers, $row);
    }

    // Retrieve employee details based on the selected company, entity, and branch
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
            'ec.employee_personal_id',
            'ec.employee_id',
            'ec.company_branch_id',
            'cb.branch_name',
        )
        ->get()
        ->keyBy('employee_id');

    // Check if any employees were found for the given branch
    if ($employees->isEmpty()) {
        return back()->with('error', 'No employees found for the selected branch.');
    }

    // Initialize variables for tracking processed data
    $processedEmployeeIds = [];
    $comparisonResults = [];

    // Loop through each row in the formatted data
    foreach ($formattedData as $rowData) {
        $employeeId = $rowData['EMPLOYEE_ID'] ?? null;
        $status = 'EmployeeNotFound';

        if ($employeeId) {
            // Skip duplicate employees
            if (in_array($employeeId, $processedEmployeeIds)) {
                $status = 'DuplicateEmployeeFound';
            } else {
                $processedEmployeeIds[] = $employeeId;

                // Check if the employee exists in the employee data
                if (isset($employees[$employeeId])) {
                    $employee = $employees[$employeeId];
                    $status = 'EmployeeFound';

                    // Prepare maternity benefit details
                    $maternity_details = ['employee_id' => $employee->employee_personal_id];

                    // Define fields that need date processing
                    $dateFields = [
                        'CONFINEMENT_START_DATE' => 'confinement_start_date',
                        'CONFINEMENT_END_DATE' => 'confinement_end_date',
                        'MISCARRIAGE_START_DATE' => 'miscarriage_start_date',
                        'MISCARRIAGE_END_DATE' => 'miscarriage_end_date',
                        'ILLNESS_START_DATE' => 'illness_start_date',
                        'ILLNESS_END_DATE' => 'illness_end_date',
                    ];

                    // Process each date field from the row data
                    foreach ($dateFields as $excelColumn => $arrayKey) {
                        $value = $rowData[$excelColumn] ?? null;
                        if (!empty($value) && $value !== '-') {
                            // If the value is numeric (Excel date format)
                            if (is_numeric($value)) {
                                $maternity_details[$arrayKey] = Date::excelToDateTimeObject($value)->format('Y-m-d');
                            } else {
                                // Try to parse the string value as a date
                                $parsedDate = Carbon::parse($value);
                                if ($parsedDate && $parsedDate->isValid()) {
                                    $maternity_details[$arrayKey] = $parsedDate->format('Y-m-d');
                                } else {
                                    // Invalid date, set to null
                                    $maternity_details[$arrayKey] = null;
                                }
                            }
                        } else {
                            // Empty or invalid date, set to null
                            $maternity_details[$arrayKey] = null;
                        }
                    }

                    // Check if maternity benefit already exists and insert or update
                    $existing = DB::table('maternity_benefit')->where('employee_id', $employee->employee_personal_id)->first();
                    if ($existing) {
                        DB::table('maternity_benefit')->where('employee_id', $employee->employee_personal_id)->update($maternity_details);
                    } else {
                        DB::table('maternity_benefit')->insert($maternity_details);
                    }
                }
            }
        }

        // Append the status and employee data for comparison results
        $comparisonResults[] = array_merge($rowData, [
            'employee_personal_id' => $employees[$employeeId]->employee_personal_id ?? null,
            'status' => $status,
        ]);
    }

    // Filter out rows that have errors (e.g., missing or duplicate employees)
    $filteredResults = array_filter($comparisonResults, fn($r) => in_array($r['status'], ['DuplicateEmployeeFound', 'EmployeeNotFound']));

    if (!empty($filteredResults)) {
        // Prepare the data for export if needed
        $exportData = array_merge(
            [['S.No', 'EMPLOYEE_ID', 'Status']],
            array_map(fn($r, $i) => [$i + 1, $r['EMPLOYEE_ID'] ?? 'N/A', $r['status']], array_values($filteredResults), array_keys($filteredResults))
        );
        // Store export data in session for later use
        session()->put('exportData', $exportData);

        // Return with success and error messages
        return back()->with([
            'success' => 'Data successfully inserted for matched employees only.',
            'danger'  => 'We found some missed, duplicate, and mismatched employees.',
        ]);
    }

    // Success message if everything is processed correctly
    return redirect()->back()->with('success', 'File uploaded and processed successfully.');
}




        public function processUploadPaid($filePath, $formData, $userId)
        {
            $fileName = basename($filePath);
            $fullPath = public_path('storage/new_common_uploads/' . $fileName);

            if (!file_exists($fullPath)) {
                throw new \Exception("File not found at: $fullPath");
            }

            // Step 1: Read Excel file
            $allSheetsData = Excel::toArray([], $fullPath);
            $rawData = collect($allSheetsData)->flatten(1)->toArray();

            // Step 2: Extract values
            $companyId = $formData['companySelect'];
            $entityId  = $formData['entitySelect'];
            $branchId  = $formData['branchSelect'];
            $fileRows  = $rawData;

            // Step 3: Validate Excel headers
            $headers = array_filter(array_map('trim', $fileRows[0]), fn($header) => $header !== '');
            $contentRegister = ContentRegister::where('page_name', 'maternity-benefit-paid')
                ->where('is_active', 1)
                ->first();

            if (!$contentRegister) {
                return back()->withErrors(['error' => 'Content register not found or inactive.']);
            }

            $databaseHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);
            if (array_diff($databaseHeaders, $headers) || array_diff($headers, $databaseHeaders)) {
                return back()->withErrors(['error' => 'Excel headers do not match expected format.']);
            }

            // Step 4: Get employees
            $employees = DB::table('emp_company_table as ec')
                ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
                ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
                ->where([
                    ['ec.company_id', $companyId],
                    ['ec.company_entity_id', $entityId],
                    ['ec.company_branch_id', $branchId],
                ])
                ->select('ec.employee_personal_id', 'ec.employee_id', 'cb.branch_state_id')
                ->get()->keyBy('employee_id');

            if ($employees->isEmpty()) {
                return back()->with('error', 'No employees found for the selected branch.');
            }

            // Step 5: Format Excel rows
            $formattedData = [];
            foreach (array_slice($fileRows, 1) as $row) {
                $row = array_map(fn($val) => trim((string)$val), array_slice($row, 0, count($headers)));
                $formattedData[] = array_combine($headers, $row);
            }

            $processedEmployeeIds = [];
            $comparisonResults = [];
            $insertCount = 0;
            $updateCount = 0;

            foreach ($formattedData as $rowData) {
                $employeeId = $rowData['EMPLOYEE_ID'] ?? null;
                $status = 'EmployeeNotFound';

                if (!$employeeId) {
                    $status = 'MissingEmployeeId';
                } elseif (in_array($employeeId, $processedEmployeeIds)) {
                    $status = 'DuplicateEmployeeFound';
                } elseif (!isset($employees[$employeeId])) {
                    $status = 'EmployeeNotFound';
                } else {
                    $status = 'EmployeeFound';
                    $processedEmployeeIds[] = $employeeId;
                    $employee = $employees[$employeeId];

                    $maternity_details = [
                        'employee_id'       => $employee->employee_personal_id,
                        'company_id'        => $companyId,
                        'company_entity_id' => $entityId,
                        'branch_entity_id'  => $branchId,
                    ];

                    $dateFields = [
                        'CONFINEMENT_START_DATE' => 'confinement_start_date',
                        'CONFINEMENT_END_DATE'   => 'confinement_end_date',
                        'MISCARRIAGE_START_DATE' => 'miscarriage_start_date',
                        'MISCARRIAGE_END_DATE'   => 'miscarriage_end_date',
                        'ILLNESS_START_DATE'     => 'illness_start_date',
                        'ILLNESS_END_DATE'       => 'illness_end_date',
                    ];

                    foreach ($dateFields as $excelColumn => $dbField) {
                        $value = $rowData[$excelColumn] ?? null;
                        if (!empty($value) && $value !== '-') {
                            try {
                                $maternity_details[$dbField] = is_numeric($value)
                                    ? Date::excelToDateTimeObject($value)->format('Y-m-d')
                                    : Carbon::parse($value)->format('Y-m-d');
                            } catch (\Exception $e) {
                                $maternity_details[$dbField] = null;
                            }
                        } else {
                            $maternity_details[$dbField] = null;
                        }
                    }

                    // Insert or update maternity_benefit
                    $existing = DB::table('maternity_benefit')
                        ->where('employee_id', $employee->employee_personal_id)
                        ->where('company_id', $companyId)
                        ->where('company_entity_id', $entityId)
                        ->where('branch_entity_id', $branchId)
                        ->first();

                    if ($existing) {
                        DB::table('maternity_benefit')->where('maternity_id', $existing->maternity_id)->update($maternity_details);
                        $updateCount++;
                    } else {
                        DB::table('maternity_benefit')->insert($maternity_details);
                        $insertCount++;
                    }

                    // PDF Registration
                    $startDate = $maternity_details['confinement_start_date'] ?? $maternity_details['miscarriage_start_date'] ?? $maternity_details['illness_start_date'] ?? null;
                    if ($startDate) {
                        $yearOnlyDate = Carbon::parse($startDate)->format('Y') . '-00-00';
                        $pdfData = [
                            'branch_id'   => $branchId,
                            'formtype'    => 'maternity',
                            'formdate'    => $yearOnlyDate,
                            'employee_id' => $employeeId,
                            'state_id'    => $employee->branch_state_id,
                        ];

                        $existingPdf = DB::table('pdf_registrations')
                            ->where('branch_id', $branchId)
                            ->where('formdate', $yearOnlyDate)
                            ->where('employee_id', $employeeId)
                            ->where('state_id', $employee->branch_state_id)
                            ->first();

                        if ($existingPdf) {
                            $pdfData['update_record_date'] = Carbon::now()->toDateString();
                            DB::table('pdf_registrations')->where('pdf_registration_id', $existingPdf->pdf_registration_id)->update($pdfData);
                        } else {
                            $pdfData['insert_record_date'] = Carbon::now()->toDateString();
                            DB::table('pdf_registrations')->insert($pdfData);
                        }
                    }
                }

                // Add to comparisonResults
                $comparisonResults[] = array_merge($rowData, [
                    'employee_personal_id' => $employees[$employeeId]->employee_personal_id ?? null,
                    'status' => $status,
                ]);
            }

            // Send Notification
            $notification = new UploadNotificationController();
            $notification->sendNotificationWithReport(
                $comparisonResults,
                $insertCount,
                $updateCount,
                $userId,
                "MaternityBenefitPaid Register",
                $companyId,
                $entityId,
                $branchId
            );

        }


}
    

