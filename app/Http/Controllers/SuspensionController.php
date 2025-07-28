<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SuspensionModel;
use Illuminate\Http\Request;
use App\Exports\SuspensionSampleExcel;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ContentRegister;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use App\Exports\MismatchedEmployeeExport;
use Illuminate\Support\Facades\Log;



use Illuminate\Support\Facades\Mail;
use ZipArchive;
use App\Models\User;
use App\Exports\UnmatchedEmployeesExport;

class SuspensionController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
   
    public function index(Request $request)
    {
        $data['modelPopFiles'] = [
            'suspension.suspension_uploadFile_pop_up','suspension.suspension_view_all_pop_up'
        ];
        $data['StatesData'] = $this->CompanyHierarchyController->getStateWiseCompanyHierarchy();

        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();
        $query = SuspensionModel::with(['company', 'companyEntity', 'branchEntity'])
        ->join('company_branch', 'company_branch.branch_entity_id', '=', 'suspension.branch_entity_id') // Correct join with company_branch
        ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
        ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'suspension.employee_id') // Join emp_company_table
        ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id') // Join employee_personal_details
        ->where('suspension.is_active', 1)
        ->select('suspension.*', 
            'employee_personal_details.first_name',
            'employee_personal_details.middle_name',
            'employee_personal_details.last_name',
            'emp_company_table.employee_id',
            'states.state_name','company_branch.branch_prefix'
        ); // Select employee name along with suspension data
        if ($request->filled('state')) {
            $query->where('company_branch.branch_state_id', $request->get('state'));
        }

        if ($request->filled('branch')) {
            $query->where('suspension.branch_entity_id', $request->get('branch'));
        }
        $data['suspension'] = $query->get();
        
        $data['page'] = "suspension.suspension_list";
        return view('admin-main-view')->with($data);
    }

    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $suspension_id = $request->query('suspension_id');
        if ($suspension_id) {
            $query = SuspensionModel::with(['company', 'companyEntity', 'branchEntity'])
            ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'suspension.employee_id') // Join emp_company_table
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id') // Join employee_personal_details
            ->where('suspension.suspension_id', $suspension_id)
            ->where('suspension.is_active', 1)
            ->select('suspension.*',
                'employee_personal_details.first_name',
                'employee_personal_details.middle_name',
                'employee_personal_details.last_name',
                'emp_company_table.employee_id',
                'emp_company_table.emp_comapny_job_id',
            );
            $data['suspension'] = $query->first();
            $data['edit'] = true; 
        } else {

            $data['edit'] = false; 

        }

        $data['page'] = "suspension.add_suspension";
        return view('admin-main-view')->with($data);
    }

    public function storeOrUpdate(Request $request, $suspension_id = null)
    {
       
        $validated = $request->merge([
            'company_id' => $request->input('company'),
            'company_entity_id' => $request->input('entity'),
            'branch_entity_id' => $request->input('branch'),
        ])->validate([
            'employee_id' => 'required|exists:emp_company_table,emp_comapny_job_id',
            'company_id' => 'required',
            'company_entity_id' => 'required',
            'branch_entity_id' => 'required',
            'branch_code' => 'required|string',
            'nature_of_misconduct' => 'required|string|max:50',
            'date_of_suspension' => 'required|date|min:0',
            'commencement_start_date' => 'nullable|date|min:0',
            'commencement_end_date' => 'nullable|date|min:0',
            'result_of_enquiry' => 'nullable|string|min:0',
            'percentage_subsistance_allowance' => 'nullable|string|min:0',
            'amount_of_subsistance_allowance_paid' => 'nullable|string|min:0',
            'suspension_remarks' => 'nullable|string|min:0',
            'subsistence_allowance_period' => 'nullable|string',
            'punishment' => 'nullable|string',
            'date_of_offence' => 'nullable|date',
        ]);
        if ($suspension_id) {
            $suspension = SuspensionModel::findOrFail($suspension_id);
            $suspension->update($validated);
            $message = 'Leave Policy updated successfully!';
        } else {
            SuspensionModel::create($validated);
            $message = 'Suspension details successfully!';
        }

        return redirect()->route('suspension.index')->with('success', $message);
    }

    public function destroy($suspension)
    {
        try {
            // Find the leave policy by ID
            $suspension = SuspensionModel::findOrFail($suspension);
    
            // Check if the policy is already inactive
            if ($suspension->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('suspension.index')->with('success', 'The Suspension is already inactive.');
            }
    
            // Mark the leave policy as inactive
            $suspension->is_active = 0;
            $suspension->save();
    
            // Redirect to the leave policies index with a success message
            return redirect()->route('suspension.index')->with('success', 'The Suspension record has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('suspension.index')->with('error', 'Suspension record not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('suspension.index')->with('error', 'Database error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('suspension.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }

public function getSuspensionDetails(Request $request)
{
    $suspension_id = $request->query('suspension_id');

    // Retrieve the suspension by ID
    $suspension = SuspensionModel::with(['company', 'companyEntity', 'branchEntity'])
    ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'suspension.employee_id') // Join emp_company_table
    ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id') // Join employee_personal_details
    ->where('suspension.suspension_id', $suspension_id)
    ->where('suspension.is_active', 1)
    ->select('suspension.*',
        'employee_personal_details.first_name',
        'employee_personal_details.middle_name',
        'employee_personal_details.last_name',
        'emp_company_table.employee_id',
        'emp_company_table.emp_comapny_job_id',
    )->first();

    if (!$suspension) {
        return response()->json(['message' => 'Suspension details not found'], 404);
    }

    return response()->json($suspension);
}
    public function downloadSuspensionSample()
    {
        return Excel::download(new SuspensionSampleExcel, 'sample_suspension_format.xlsx');
    }

    public function uploadSuspensionFile(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:csv,xlsx,xls|max:2048',
        'companySelect' => 'required',
        'entitySelect' => 'required',
        'branchSelect' => 'required',
    ]);

    // Extract company, entity, and branch details
    $companyId = $request->input('companySelect');
    $entityId = $request->input('entitySelect');
    $branchId = $request->input('branchSelect');
    
    if (!$request->hasFile('file')) {
        return back()->with('error', 'No file selected.');
    }

    // Get the uploaded file and its details
    $file = $request->file('file');
    $fileName = $file->getClientOriginalName();

    // Store the uploaded file
    $filePath = $file->storeAs('uploads', $fileName, 'public');
    $fullPath = storage_path('app/public/uploads/' . $fileName);

    // Load the Excel file into an array
    $rows = Excel::toArray([], $file);
    $sheet = $rows[0] ?? []; // Assuming a single sheet

    // Validate sheet content
    if (count($sheet) < 2) {
        return back()->with(['error'=>'The file must contain a header row and at least one data row.']);
    }

    $headers = array_map('trim', $sheet[0]);

    // Fetch expected headers
    $contentRegister = ContentRegister::where('page_name', 'suspension')->where('is_active', 1)->first();
   
    if (!$contentRegister) {
        return back()->withErrors(['error' => 'Content register not found or inactive.']);
    }

    $databaseHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);
    if (array_diff($databaseHeaders, $headers) || array_diff($headers, $databaseHeaders)) {
        return back()->withErrors(['error' => 'Excel headers do not match expected format.']);
    }

    try {
        // Fetch employee details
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
            ->select('ec.emp_comapny_job_id', 'ec.employee_id', 'ec.company_branch_id', 'cb.branch_name')
            ->get()
            ->keyBy('employee_id');
        if ($employees->isEmpty()) {
            return back()->with('error', 'No employees found for this branch.');
        }

        $processedEmployeeIds = [];
        $duplicateEmployeeIds = [];
        $notFoundEmployees = [];
        $comparisonResults = [];

        foreach (array_slice($sheet, 1) as $row) {
            if (count($headers) !== count($row)) {
                return back()->withErrors(['error' => 'Column mismatch between headers and data rows.']);
            }

            $rowData = array_combine($headers, $row);
            $employeeId = $rowData['EMPLOYEE_ID'] ?? null;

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
                $comparisonResults[] = array_merge($rowData, ['status' => 'EmployeeNotFound']);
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

        foreach (array_slice($sheet, 1) as $row) {
            $rowData = array_combine($headers, $row);
            $employeeId = $rowData['EMPLOYEE_ID'] ?? null;

            if (!$employeeId || !isset($employees[$employeeId])) {
                continue;
            }

            $suspension_details = [
                'branch_code' => $rowData['BRANCH_CODE'],
                'employee_id' => $employees[$employeeId]->emp_comapny_job_id,
                'company_id' => $companyId,
                'company_entity_id' => $entityId,
                'branch_entity_id' => $branchId,
                'nature_of_misconduct' => $rowData['NATURE_MISCONDUCT'],
                'result_of_enquiry' => $rowData['RESULT_OF_ENQUIRY'],
                'percentage_subsistance_allowance' => $rowData['PERCENTAGE_SUBSISTANCE_ALLOWANCE'],
                'amount_of_subsistance_allowance_paid' => $rowData['AMOUNT_OF_SUBSISTANCE_ALLOWANCE_PAID'],
                'suspension_remarks' => $rowData['REMARKS'],
            ];

            // Handle Other Date Fields
            $dateFields = [
                'DATE_OF_SUSPENSION' => 'date_of_suspension',
                'COMMENCEMENT_START_DATE' => 'commencement_start_date',
                'COMMENCEMENT_END_DATE' => 'commencement_end_date',
            ];

            foreach ($dateFields as $excelColumn => $arrayKey) {
                if (!empty($rowData[$excelColumn])) {
                    if (is_numeric($rowData[$excelColumn])) {
                        $suspension_details[$arrayKey] = Date::excelToDateTimeObject($rowData[$excelColumn])->format('Y-m-d');
                    } else {
                        try {
                            $suspension_details[$arrayKey] = Carbon::parse($rowData[$excelColumn])->format('Y-m-d');
                        } catch (\Exception $e) {
                            $suspension_details[$arrayKey] = null;
                        }
                    }
                } else {
                    $suspension_details[$arrayKey] = null;
                }
            }

            // Insert or update the record
            DB::table('suspension')->insert(
                $suspension_details
            );
        }

        return redirect()->back()->with('success', 'File uploaded and processed successfully.');

    } catch (\Exception $e) {
        Log::error('Error during processing: ' . $e->getMessage());
        return redirect()->back()->withErrors(['error' => $e->getMessage()]);
    }
}


        public function processUpload($filePath, $formData, $userId)
        {
            $fullPath = public_path('storage/' . $filePath);

            if (!file_exists($fullPath)) {
                throw new \Exception("File not found at path: $fullPath");
            }

            // Read and flatten Excel data
            $allSheetsData = Excel::toArray([], $fullPath);
            $data = collect($allSheetsData)->flatten(1)->toArray();

            $request = Request::create('', 'POST', [
                'file' => $data,
                'companySelect' => $formData['companySelect'],
                'entitySelect' => $formData['entitySelect'],
                'branchSelect' => $formData['branchSelect'],
                'date_range' => $formData['date_range'],
            ]);

            $companyId = $request->input('companySelect');
            $entityId = $request->input('entitySelect');
            $branchId = $request->input('branchSelect');
            $file = $request->input('file');

            // Validate headers
            $headers = array_filter(array_map('trim', $file[0]), fn($header) => $header !== '');
            $contentRegister = ContentRegister::where('page_name', 'suspension')->where('is_active', 1)->first();

            if (!$contentRegister) {
                return back()->withErrors(['error' => 'Content register not found or inactive.']);
            }

            $expectedHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);
            if (array_diff($expectedHeaders, $headers) || array_diff($headers, $expectedHeaders)) {
                return back()->withErrors(['error' => 'Excel headers do not match expected format.']);
            }

            // Get employee mapping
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
                ->select('ec.emp_comapny_job_id', 'ec.employee_id', 'ec.company_branch_id', 'cb.branch_name')
                ->get()
                ->keyBy('employee_id');

            if ($employees->isEmpty()) {
                return back()->with('error', 'No employees found for this branch.');
            }

            // Process file rows
            $formattedData = [];
            foreach (array_slice($file, 1) as $row) {
                $row = array_map(fn($val) => trim((string)$val), array_slice($row, 0, count($headers)));
                $formattedData[] = array_combine($headers, $row);
            }

            $filteredArray = array_filter($formattedData, fn($row) => collect($row)->filter()->isNotEmpty());

            $processedEmployeeIds = [];
            $duplicateEmployeeIds = [];
            $notFoundEmployees = [];
            $comparisonResults = [];

            foreach ($filteredArray as $rowData) {
                $employeeId = $rowData['EMPLOYEE_ID'] ?? null;

                if ($employeeId) {
                    if (in_array($employeeId, $processedEmployeeIds)) {
                        $duplicateEmployeeIds[] = $employeeId;
                        $comparisonResults[] = array_merge($rowData, ['status' => 'DuplicateEmployeeFound']);
                        continue;
                    }

                    $processedEmployeeIds[] = $employeeId;

                    if (isset($employees[$employeeId])) {
                        $employee = $employees[$employeeId];
                        $comparisonResults[] = array_merge($rowData, [
                            'emp_company_job_id' => $employee->emp_comapny_job_id,
                            'status' => 'EmployeeFound'
                        ]);
                    } else {
                        $notFoundEmployees[] = $employeeId;
                        $comparisonResults[] = array_merge($rowData, ['status' => 'EmployeeNotFound']);
                    }
                } else {
                    $comparisonResults[] = array_merge($rowData, ['status' => 'MissingEmployeeID']);
                }
            }

            $matchedResults = array_filter($comparisonResults, fn($r) => $r['status'] === 'EmployeeFound');
            $insertCount = 0;
            $updateCount = 0;

            foreach ($matchedResults as $rowData) {
                $employeeId = $rowData['EMPLOYEE_ID'];
                if (!$employeeId || !isset($employees[$employeeId])) {
                    continue;
                }

                $employee = $employees[$employeeId];

                $suspension_details = [
                    'branch_code' => $rowData['BRANCH_CODE'],
                    'employee_id' => $employee->emp_comapny_job_id,
                    'company_id' => $companyId,
                    'company_entity_id' => $entityId,
                    'branch_entity_id' => $branchId,
                    'nature_of_misconduct' => $rowData['NATURE_MISCONDUCT'],
                    'result_of_enquiry' => $rowData['RESULT_OF_ENQUIRY'],
                    'percentage_subsistance_allowance' => $rowData['PERCENTAGE_SUBSISTANCE_ALLOWANCE'],
                    'amount_of_subsistance_allowance_paid' => $rowData['AMOUNT_OF_SUBSISTANCE_ALLOWANCE_PAID'],
                    'suspension_remarks' => $rowData['REMARKS'],
                    'subsistence_allowance_period' => $rowData['subsistence_allowance_period'] ?? null,
                    'punishment' => $rowData['punishment'] ?? null,
                    'date_of_offence' => !empty($rowData['date_of_offence']) ? Carbon::parse(is_numeric($rowData['date_of_offence']) ? Date::excelToDateTimeObject($rowData['date_of_offence']) : $rowData['date_of_offence'])->format('Y-m-d') : null,
                ];

                $dateFields = [
                    'DATE_OF_SUSPENSION' => 'date_of_suspension',
                    'COMMENCEMENT_START_DATE' => 'commencement_start_date',
                    'COMMENCEMENT_END_DATE' => 'commencement_end_date',
                ];

                foreach ($dateFields as $excelKey => $fieldKey) {
                    $val = $rowData[$excelKey] ?? null;
                    if (!empty($val)) {
                        $suspension_details[$fieldKey] = is_numeric($val)
                            ? Date::excelToDateTimeObject($val)->format('Y-m-d')
                            : Carbon::parse($val)->format('Y-m-d');
                    } else {
                        $suspension_details[$fieldKey] = null;
                    }
                }

                $formattedDate = $suspension_details['date_of_suspension'];

                $affected = DB::table('suspension')->updateOrInsert(
                    [
                        'branch_entity_id'     => $suspension_details['branch_entity_id'],
                        'employee_id'          => $suspension_details['employee_id'],
                        'company_id'           => $suspension_details['company_id'],
                        'company_entity_id'    => $suspension_details['company_entity_id'],
                        'date_of_suspension'   => $formattedDate,
                    ],
                    $suspension_details
                );

                if ($affected) {
                    $insertCount++;
                } else {
                    $updateCount++;
                }
            }

            // Email preparation
            $user = User::find($userId);
            $email = optional($user)->email;

            $filteredResults = array_filter($comparisonResults, fn($r) =>
                in_array($r['status'], ['DuplicateEmployeeFound', 'EmployeeNotFound', 'MissingEmployeeID'])
            );

            if (!empty($filteredResults)) {
                $timestamp = now()->format('Ymd_His');
                $fileName = "unmatched_employees_{$timestamp}.xlsx";
                $zipFileName = "unmatched_employees_{$timestamp}.zip";
                $excelPath = storage_path("app/$fileName");
                $zipPath = storage_path("app/$zipFileName");

                $exportData = [['S.No', 'EMPLOYEE_ID', 'Status']];
                foreach ($filteredResults as $index => $r) {
                    $exportData[] = [$index + 1, $r['EMPLOYEE_ID'] ?? 'N/A', $r['status']];
                }

                Excel::store(new UnmatchedEmployeesExport($exportData), $fileName, 'local');

                $zip = new ZipArchive;
                if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
                    if (file_exists($excelPath)) {
                        $zip->addFile($excelPath, $fileName);
                    }

                    $folderPath = storage_path('app/docs/unmatched');
                    if (file_exists($folderPath)) {
                        $files = new RecursiveIteratorIterator(
                            new RecursiveDirectoryIterator($folderPath),
                            RecursiveIteratorIterator::LEAVES_ONLY
                        );

                        foreach ($files as $file) {
                            if (!$file->isDir()) {
                                $filePath = $file->getRealPath();
                                $relativePath = 'docs/unmatched/' . substr($filePath, strlen($folderPath) + 1);
                                $zip->addFile($filePath, $relativePath);
                            }
                        }
                    }

                    $zip->close();
                }

                if (!empty($email) && file_exists($zipPath)) {
                    Mail::raw('Suspension upload completed successfully. Please find attached the unmatched employee report and documents.', function ($message) use ($email, $zipPath) {
                        $message->to($email)
                                ->subject('Suspension Upload Successfully – Unmatched Employee Report Found')
                                ->attach($zipPath);
                    });

                    // Delete Excel after mailing
                    if (file_exists($excelPath)) {
                        unlink($excelPath);
                    }
                }
            } else {
                if (!empty($email)) {
                    Mail::raw("Suspension upload completed successfully.\nInserted records: $insertCount\nUpdated records: $updateCount.", function ($message) use ($email) {
                        $message->to($email)->subject('Suspension Upload Success');
                    });
                }
            }

        }



public function processUploadold($filePath, $formData, $userId)
{
    $fullPath = public_path('storage/' . $filePath);

    if (!file_exists($fullPath)) {
        return back()->withErrors(['error' => "File not found at path: $fullPath"]);
    }

    // Read Excel file
    $allSheetsData = Excel::toArray([], $fullPath);
    $sheetData = collect($allSheetsData)->flatten(1)->toArray();

    // Remove empty rows
    $sheetData = array_filter($sheetData, function ($row) {
        return !empty(array_filter($row, fn($cell) => trim($cell) !== ''));
    });
    $sheetData = array_values($sheetData);

    if (count($sheetData) < 2) {
        return back()->withErrors(['error' => 'No data rows found in the Excel file.']);
    }

    // Get headers
    $rawHeaders = array_map('trim', $sheetData[0]);
    $headers = array_values(array_filter($rawHeaders, fn($val) => $val !== ''));

    // Extract form data
    $companyId = $formData['companySelect'];
    $entityId = $formData['entitySelect'];
    $branchId = $formData['branchSelect'];

    // Get header definition
    $contentRegister = ContentRegister::where('page_name', 'suspension')->where('is_active', 1)->first();

    if (!$contentRegister) {
        return back()->withErrors(['error' => 'Content register not found or inactive.']);
    }

    $databaseHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);

    if (array_diff($databaseHeaders, $headers) || array_diff($headers, $databaseHeaders)) {
        return back()->withErrors(['error' => 'Excel headers do not match expected format.']);
    }

    // Get employees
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
        ->select('ec.emp_comapny_job_id', 'ec.employee_id', 'ec.company_branch_id', 'cb.branch_name')
        ->get()
        ->keyBy('employee_id');

    if ($employees->isEmpty()) {
        return back()->withErrors(['error' => 'No employees found for this branch.']);
    }

    // Process rows
    $processedEmployeeIds = [];
    $duplicateEmployeeIds = [];
    $notFoundEmployees = [];
    $mappedData = [];

    for ($i = 1; $i < count($sheetData); $i++) {
        $row = array_map('trim', $sheetData[$i]);
        if (count($row) >= count($headers)) {
            $row = array_slice($row, 0, count($headers));
            $mappedData[] = array_combine($headers, $row);
        }
    }

    foreach ($mappedData as $rowData) {
        $employeeId = $rowData['EMPLOYEE_ID'] ?? null;

        if (!$employeeId) {
            continue;
        }

        if (in_array($employeeId, $processedEmployeeIds)) {
            $duplicateEmployeeIds[] = $employeeId;
            continue;
        }

        $processedEmployeeIds[] = $employeeId;

        if (!isset($employees[$employeeId])) {
            $notFoundEmployees[] = $employeeId;
            continue;
        }

        $employee = $employees[$employeeId];

        $suspensionDetails = [
            'branch_code' => $rowData['BRANCH_CODE'] ?? null,
            'employee_id' => $employee->emp_comapny_job_id,
            'company_id' => $companyId,
            'company_entity_id' => $entityId,
            'branch_entity_id' => $branchId,
            'nature_of_misconduct' => $rowData['NATURE_MISCONDUCT'] ?? null,
            'result_of_enquiry' => $rowData['RESULT_OF_ENQUIRY'] ?? null,
            'percentage_subsistance_allowance' => $rowData['PERCENTAGE_SUBSISTANCE_ALLOWANCE'] ?? null,
            'amount_of_subsistance_allowance_paid' => $rowData['AMOUNT_OF_SUBSISTANCE_ALLOWANCE_PAID'] ?? null,
            'suspension_remarks' => $rowData['REMARKS'] ?? null,
            'DATE_OF_SUSPENSION' => $this->parseExcelDate($rowData['DATE_OF_SUSPENSION'] ?? null),
            'COMMENCEMENT_START_DATE' => $this->parseExcelDate($rowData['COMMENCEMENT_START_DATE'] ?? null),
            'COMMENCEMENT_END_DATE' => $this->parseExcelDate($rowData['COMMENCEMENT_END_DATE'] ?? null),
        ];

        DB::table('suspension')->insert($suspensionDetails);
    }

    return back()->with('success', 'Suspension data uploaded successfully. ' . count($processedEmployeeIds) . ' rows processed. Duplicates skipped: ' . count($duplicateEmployeeIds) . '. Not matched: ' . count($notFoundEmployees));
}

}
