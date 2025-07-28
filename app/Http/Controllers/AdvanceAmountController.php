<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AdvanceAmountModel;
use Illuminate\Http\Request;
use App\Exports\AdvanceAmountSampleExcel;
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

class AdvanceAmountController extends Controller
{
    protected $CompanyHierarchyController;

    public function __construct(CompanyHierarchyController $CompanyHierarchyController)
    {
        $this->CompanyHierarchyController = $CompanyHierarchyController;
    }
   
    public function index(Request $request)
    {
        $data['modelPopFiles'] = [
            'advanceAmount.advance_amount_uploadFile_pop_up','advanceAmount.view_advance_amount_pop_up'
        ];
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $query = AdvanceAmountModel::with(['company', 'companyEntity', 'branchEntity'])
        ->join('company_branch', 'company_branch.branch_entity_id', '=', 'advance_amount.branch_entity_id') // Correct join with company_branch
        ->join('states', 'company_branch.branch_state_id', '=', 'states.id')
        ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'advance_amount.employee_id') // Join emp_company_table
        ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id') // Join employee_personal_details
        ->where('advance_amount.is_active', 1)
        ->select('advance_amount.*', 
            'employee_personal_details.first_name',
            'employee_personal_details.middle_name',
            'employee_personal_details.last_name',
            'emp_company_table.employee_id',
            'states.state_name','company_branch.branch_prefix'
        ); // Select employee name along with suspension data
        if ($request->filled('branch')) {
            $query->where('advance_amount.branch_entity_id', $request->get('branch'));
        }
        $data['advance'] = $query->get();
        
        $data['page'] = "advanceAmount.advance_amount_list";
        return view('admin-main-view')->with($data);
    }

    public function create(Request $request)
    {
        $data['companies'] = $this->CompanyHierarchyController->getCompanyHierarchy();

        $advance_amount_id = $request->query('advance_amount_id');
        if ($advance_amount_id) {
            $query = AdvanceAmountModel::with(['company', 'companyEntity', 'branchEntity'])
            ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'advance_amount.employee_id') // Join emp_company_table
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id') // Join employee_personal_details
            ->where('advance_amount.advance_amount_id', $advance_amount_id)
            ->where('advance_amount.is_active', 1)
            ->select('advance_amount.*',
                'employee_personal_details.first_name',
                'employee_personal_details.middle_name',
                'employee_personal_details.last_name',
                'emp_company_table.employee_id',
                'emp_company_table.emp_comapny_job_id',
            );
            $data['advance'] = $query->first();
            $data['edit'] = true; 
        } else {

            $data['edit'] = false; 

        }

        $data['page'] = "advanceAmount.add_advance_amount";
        return view('admin-main-view')->with($data);
    }

    public function storeOrUpdate(Request $request, $advance_amount_id = null)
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
            'month' => 'required|date_format:Y-m',
            'advance_amount_paid' => 'required',
            'advance_amount_date' => 'required|date',
            'advance_purpose' => 'nullable|String',
            'no_of_advance_installment' => 'nullable|String',
            'postponements_advance_date' => 'nullable|date',
            'postponements_granted' => 'nullable|string',
            'date_of_total_amount_repaid' => 'nullable|date',
            'remarks' => 'nullable|string|min:0',
        ]);

        if ($advance_amount_id) {
            $advance = AdvanceAmountModel::findOrFail($advance_amount_id);
            $advance->update($validated);
            $message = 'Advance Amount updated successfully!';
        } else {
            AdvanceAmountModel::create($validated);
            $message = 'Advance Amount details Added successfully!';
        }

        return redirect()->route('advance-amount.index')->with('success', $message);
    }

    public function destroy($advance)
    {
        try {
            // Find the leave policy by ID
            $advance = AdvanceAmountModel::findOrFail($advance);
    
            // Check if the policy is already inactive
            if ($advance->is_active == 0) {
                // If the policy is already inactive, redirect with a success message
                return redirect()->route('advance-amount.index')->with('success', 'The Advance Amount is already inactive.');
            }
    
            // Mark the leave policy as inactive
            $advance->is_active = 0;
            $advance->save();
    
            // Redirect to the leave policies index with a success message
            return redirect()->route('advance-amount.index')->with('success', 'The Advance Amount record has been deactivated successfully.');
    
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // If the policy is not found, redirect with an error message
            return redirect()->route('advance-amount.index')->with('error', 'Advance Amount record not found.');
        } catch (\Illuminate\Database\QueryException $e) {
            // If there is a database error, redirect with an error message
            return redirect()->route('advance-amount.index')->with('error', 'Advance Amount error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Catch any other exceptions
            return redirect()->route('advance-amount.index')->with('error', 'An unexpected error occurred: ' . $e->getMessage());
        }
    }
    public function getAdvanceDetails(Request $request)
    {
        $advance_amount_id = $request->query('advance_amount_id');
        // Retrieve the advance amount details by ID
        $advance = AdvanceAmountModel::with(['company', 'companyEntity', 'branchEntity'])
            ->join('emp_company_table', 'emp_company_table.emp_comapny_job_id', '=', 'advance_amount.employee_id') // Join emp_company_table
            ->join('employee_personal_details', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id') // Join employee_personal_details
            ->where('advance_amount.advance_amount_id', $advance_amount_id) // Correct ID column
            ->where('advance_amount.is_active', 1)
            ->select(
                'advance_amount.*',
                'employee_personal_details.first_name',
                'employee_personal_details.middle_name',
                'employee_personal_details.last_name',
                'emp_company_table.employee_id',
                'emp_company_table.emp_comapny_job_id',
            )->first();
    
        if (!$advance) {
            return response()->json(['message' => 'Advance details not found'], 404);
        }
    
        return response()->json($advance);
    }
    public function downloadAdvanceAmountSample()
    {
        return Excel::download(new AdvanceAmountSampleExcel, 'sample_advance_amount_format.xlsx');
    }



    public function uploadAdvanceFile(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xlsx,xls|max:2048',
            'companySelect' => 'required',
            'entitySelect' => 'required',
            'branchSelect' => 'required',
        ]);
    
        $companyId = $request->input('companySelect');
        $entityId = $request->input('entitySelect');
        $branchId = $request->input('branchSelect');
    
        if (!$request->hasFile('file')) {
            return back()->with('error', 'No file selected.');
        }
    
        $file = $request->file('file');
        $fileName = $file->getClientOriginalName();
        $filePath = $file->storeAs('uploads', $fileName, 'public');
        $fullPath = storage_path('app/public/uploads/' . $fileName);
    
        $rows = Excel::toArray([], $file);
        $sheet = $rows[0] ?? [];
    
        if (count($sheet) < 2) {
            return back()->with('error', 'The file must contain a header row and at least one data row.');
        }
    
        $headers = array_filter(array_map('trim', $sheet[0]), function ($header) {
            return $header !== '';
        });
    
        $contentRegister = ContentRegister::select('header_details')
            ->where('page_name', 'advance-amount')
            ->where('is_active', 1)
            ->first();
    
        if (!$contentRegister) {
            return back()->withErrors(['error' => 'Content register not found or inactive.']);
        }
    
        $databaseHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);
        if (array_diff($databaseHeaders, $headers) || array_diff($headers, $databaseHeaders)) {
            return back()->withErrors(['error' => 'Excel headers do not match expected format.']);
        }
    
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
    
            $formattedData = [];
            foreach (array_slice($sheet, 1) as $row) {
                $row = array_map(function ($value) {
                    return trim((string) $value);
                }, array_slice($row, 0, count($headers)));
                if (!array_filter($row)) continue; // Skip empty row
                $formattedData[] = array_combine($headers, $row);
            }
    
            foreach ($formattedData as $rowData) {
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
                    $emp_comapny_job_id = $employee->emp_comapny_job_id;

                    $status = 'EmployeeFound';
                    $comparisonResults[] = array_merge($rowData, ['emp_company_job_id' => $emp_comapny_job_id, 'status' => $status]);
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
    
            foreach ($formattedData as $rowData) {
                $employeeId = $rowData['EMPLOYEE_ID'] ?? null;
    
                if (!$employeeId || !isset($employees[$employeeId])) {
                    continue;
                }
                $advance_amount_details = [
                    'employee_id' => $emp_comapny_job_id,
                    'company_id' => $companyId,
                    'company_entity_id' => $entityId,
                    'branch_entity_id' => $branchId,
                    'branch_code' => $rowData['BRANCH_CODE'],
                    'advance_amount_paid' => $rowData['ADVANCE_AMOUNT'],
                    'advance_purpose' => $rowData['ADVANCE_PURPOSE'],
                    'no_of_advance_installment' => $rowData['NO_OF_INSTALLMENT'],
                    'postponements_granted' => $rowData['POSTPONEMENT_GRANTED'],
                    'remarks' => $rowData['REMARKS'],
                ];
    
                if (!empty($rowData['ADVANCE_MONTH'])) {
                    if (is_numeric($rowData['ADVANCE_MONTH'])) {
                        $advance_amount_details['month'] = Date::excelToDateTimeObject($rowData['ADVANCE_MONTH'])->format('Y-m');
                    } else {
                        try {
                            $advance_amount_details['month'] = Carbon::parse($rowData['ADVANCE_MONTH'])->format('Y-m');
                        } catch (\Exception $e) {
                            $advance_amount_details['month'] = null;
                        }
                    }
                } else {
                    $advance_amount_details['month'] = null;
                }
    
                $dateFields = [
                    'ADVANCE_AMOUNT_PAID_DATE' => 'advance_amount_date',
                    'POSTPONEMENT_DATE' => 'postponements_advance_date',
                    'DATE_OF_TOTAL_AMOUNT_PAID' => 'date_of_total_amount_repaid',
                ];

                foreach ($dateFields as $excelKey => $dbColumn) {
                    if (!empty($rowData[$excelKey])) {
                        if (is_numeric($rowData[$excelKey])) {
                            $advance_amount_details[$dbColumn] = Date::excelToDateTimeObject($rowData[$excelKey])->format('Y-m-d');
                        } else {
                            try {
                                $advance_amount_details[$dbColumn] = Carbon::parse($rowData[$excelKey])->format('Y-m-d');
                            } catch (\Exception $e) {
                                $advance_amount_details[$dbColumn] = null;
                            }
                        }
                    } else {
                        $advance_amount_details[$dbColumn] = null;
                    }
                }

    
                DB::table('advance_amount')->insert($advance_amount_details);
            }
    
            return redirect()->back()->with('success', 'File uploaded and processed successfully.');
    }
    



        public function processUpload($filePath, $formData, $userId)
        {
            $fullPath = public_path('storage/' . $filePath);

            if (!file_exists($fullPath)) {
                throw new \Exception("File not found at path: $fullPath");
            }

            // Read all sheets data from Excel file
            $allSheetsData = Excel::toArray([], $fullPath);

            // Flatten all sheets rows into a single array of rows
            $data = collect($allSheetsData)->flatten(1)->toArray();

            $request = Request::create('', 'POST', [
                'file'          => $data,
                'companySelect' => $formData['companySelect'],
                'entitySelect'  => $formData['entitySelect'],
                'branchSelect'  => $formData['branchSelect'],
                'date_range'    => $formData['date_range'],
            ]);

            $companyId = $request->input('companySelect');
            $entityId = $request->input('entitySelect');
            $branchId = $request->input('branchSelect');

            $file = $request->input('file');

            $headers = array_filter(array_map('trim', $file[0]), function ($header) {
                return $header !== '';
            });

            $contentRegister = ContentRegister::select('header_details')
                ->where('page_name', 'advance-amount')
                ->where('is_active', 1)
                ->first();

            if (!$contentRegister) {
                return back()->withErrors(['error' => 'Content register not found or inactive.']);
            }

            $databaseHeaders = array_keys(json_decode($contentRegister->header_details, true) ?? []);
            if (array_diff($databaseHeaders, $headers) || array_diff($headers, $databaseHeaders)) {
                return back()->withErrors(['error' => 'Excel headers do not match expected format.']);
            }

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

            $insertCount = 0;
            $updateCount = 0;

            $formattedData = [];
            foreach (array_slice($file, 1) as $row) {
                $row = array_map(function ($value) {
                    return trim((string)$value);
                }, array_slice($row, 0, count($headers)));
                if (!array_filter($row)) continue;
                $formattedData[] = array_combine($headers, $row);
            }

            foreach ($formattedData as $rowData) {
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

            // dd($comparisonResults); // Uncomment for debugging

            $matchedResults = array_filter($comparisonResults, fn($r) => $r['status'] === 'EmployeeFound');

            foreach ($matchedResults as $rowData) {
                $employeeId = $rowData['EMPLOYEE_ID'] ?? null;

                if (!$employeeId || !isset($employees[$employeeId])) {
                    continue;
                }

                $employee = $employees[$employeeId]; // Get employee object

                $advance_amount_details = [
                    'employee_id' => $employee->emp_comapny_job_id, // <- Fixed: you were using $emp_comapny_job_id which was undefined
                    'company_id' => $companyId,
                    'company_entity_id' => $entityId,
                    'branch_entity_id' => $branchId,
                    'branch_code' => $rowData['BRANCH_CODE'],
                    'advance_amount_paid' => $rowData['ADVANCE_AMOUNT'],
                    'advance_purpose' => $rowData['ADVANCE_PURPOSE'],
                    'no_of_advance_installment' => $rowData['NO_OF_INSTALLMENT'],
                    'postponements_granted' => $rowData['POSTPONEMENT_GRANTED'],
                    'remarks' => $rowData['REMARKS'],
                ];

                if (!empty($rowData['ADVANCE_MONTH'])) {
                    if (is_numeric($rowData['ADVANCE_MONTH'])) {
                        $advance_amount_details['month'] = Date::excelToDateTimeObject($rowData['ADVANCE_MONTH'])->format('Y-m');
                    } else {
                        try {
                            $advance_amount_details['month'] = Carbon::parse($rowData['ADVANCE_MONTH'])->format('Y-m');
                        } catch (\Exception $e) {
                            $advance_amount_details['month'] = null;
                        }
                    }
                } else {
                    $advance_amount_details['month'] = null;
                }

                $dateFields = [
                    'ADVANCE_AMOUNT_PAID_DATE' => 'advance_amount_date',
                    'POSTPONEMENT_DATE' => 'postponements_advance_date',
                    'DATE_OF_TOTAL_AMOUNT_PAID' => 'date_of_total_amount_repaid',
                ];

                foreach ($dateFields as $excelKey => $dbColumn) {
                    if (!empty($rowData[$excelKey])) {
                        if (is_numeric($rowData[$excelKey])) {
                            $advance_amount_details[$dbColumn] = Date::excelToDateTimeObject($rowData[$excelKey])->format('Y-m-d');
                        } else {
                            try {
                                $advance_amount_details[$dbColumn] = Carbon::parse($rowData[$excelKey])->format('Y-m-d');
                            } catch (\Exception $e) {
                                $advance_amount_details[$dbColumn] = null;
                            }
                        }
                    } else {
                        $advance_amount_details[$dbColumn] = null;
                    }
                }

                $affected = DB::table('advance_amount')->updateOrInsert($advance_amount_details);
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
                    Mail::raw('Advance upload completed successfully. Please find attached the unmatched employee report and documents.', function ($message) use ($email, $zipPath) {
                        $message->to($email)
                            ->subject('Advance Upload Successfully – Unmatched Employee Report Found')
                            ->attach($zipPath);
                    });

                    if (file_exists($excelPath)) {
                        unlink($excelPath);
                    }
                }
            } else {
                if (!empty($email)) {
                    Mail::raw("Advance upload completed successfully.\nInserted records: $insertCount\nUpdated records: $updateCount.", function ($message) use ($email) {
                        $message->to($email)->subject('Advance Upload Success');
                    });
                }
            }
        }

    


}
