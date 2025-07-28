<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\PayRegister;
use App\Models\SubPayRegister;
use App\Models\AttendanceRegister;
use App\Models\ContentRegister;
use Carbon\Carbon;
use DateTime;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\SubPayReg;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;

use App\Models\User;


use Illuminate\Support\Facades\Mail;
use ZipArchive;
use App\Exports\UnmatchedEmployeesExport;

use Carbon\CarbonPeriod;
use Illuminate\Http\JsonResponse;

use App\Models\UnpaidAccumulation;

use App\Models\StateWiseAllForms;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use App\Jobs\ProcessPayRegisterUploadJob;
use App\Jobs\ProcessPayRegisterUploadFinalSteps;

use App\Models\MonthlyAttendanceRecord;



class PayRegReportController extends Controller
{




    public function payreguploadjob(Request $request)
        {

            // 1. Validate the input
            $request->validate([
                'file' => 'required|file|mimes:xlsx,xls,csv',
                'companySelect' => 'required|string',
                'entitySelect' => 'required|string',
                'branchSelect' => 'required|string',
                'date_range' => 'required',
            ]);

            // 2. Store file
            $filePath = $request->file('file')->store('payreg_uploads');

            // 3. Extract form data
            $formData = [
                'companySelect' => $request->input('companySelect'),
                'entitySelect'  => $request->input('entitySelect'),
                'branchSelect'  => $request->input('branchSelect'),
                'date_range' => $request->input('date_range'),
            ];

            // 4. Authenticated user ID
            $userId = $request->user()->id;
            // $this->processUploadFromJob($filePath, $formData, $userId);
            // 5. Dispatch the job with these values
            ProcessPayRegisterUploadJob::dispatch($filePath, $formData, $userId);

            // 6. Return back with message
            return back()->with('success', 'Upload is being processed. You’ll be notified upon completion.');
    }


    public function processUpload($filePath, $formData, $userId)
        {
            $fullPath = public_path('storage/' . $filePath);

            if (!file_exists($fullPath)) {
                throw new \Exception("File not found at path: $fullPath");
            }

            // Step 1: Read Excel and flatten
            $allSheetsData = Excel::toArray([], $fullPath);
            $data = collect($allSheetsData)->flatten(1)->toArray();

            $request = Request::create('', 'POST', [
                'file'          => $data,
                'companySelect' => $formData['companySelect'],
                'entitySelect'  => $formData['entitySelect'],
                'branchSelect'  => $formData['branchSelect'],
                'date_range'    => $formData['date_range'],
            ]);

            // Step 2: Process and validate
            $formattedData = $this->handleFileProcessing($request);
            if (!empty($formattedData['error'])) {
                return back()->with('error', $formattedData['error']);
            }
            if (empty($formattedData['data'])) {
                return back()->with('error', 'Uploaded file is empty or invalid.');
            }

            // Step 3: Get employees
            $employees = $this->getEmployeesByBranch($request);

            // Step 4: Compare uploaded data
            $result = $this->compareEmployees($formattedData['data'], $employees);
            if ($result['error']) {
                return back()->with('error', $result['message']);
            }

            $comparisonResults = $result['data'];
            $matchedResults = array_filter($comparisonResults, fn($r) => $r['status'] === 'EmployeeFound');

            // Step 5: PayReg upload check
            $payCheck = $this->isPayregUploadAllowed($formattedData, $employees, $matchedResults);
            if (!empty($payCheck['error'])) {
                return back()->with('error', $payCheck['error']);
            }

            // Step 6: Abort if any formula is found
            $this->abortIfFormulaFound($payCheck['data']);

            // Step 7: Process valid employees
            $validEmployees = collect($payCheck['data'])->filter(fn($e) =>
                in_array($e['checkedstatus'], [1, 2])
            );

            // ✅ Initialize insert/update counters
            $insertCount = 0;
            $updateCount = 0;

            if ($validEmployees->isNotEmpty()) {
                $branchEntityId = $employees->first()->company_branch_id ?? null;
                $startingDate = $formattedData['start_date'] ?? null;
                $endingDate = $formattedData['end_date'] ?? null;
                $timestamp = now();
                $insertSubPayRegRecords = [];

                foreach ($validEmployees as $emp) {
                    $employeeId = $emp['emp_company_job_id'] ?? null;
                    $checkedStatus = $emp['checkedstatus'];

                    unset($emp['checkedstatus'], $emp['status'], $emp['emp_company_job_id']);
                    $subPayRegColumns = (new SubPayReg())->getFillable();
                    $subPayRegData = Arr::only($emp, $subPayRegColumns);

                    $payRegData = [
                        'employee_id'        => $employeeId,
                        'monthly_start_date' => $startingDate,
                        'monthly_end_date'   => $endingDate,
                        'branch_entity_id'   => $branchEntityId,
                        'updated_at'         => $timestamp,
                        'created_at'         => $timestamp,
                    ];

                    if ($checkedStatus == 2) {
                        $payRegister = PayRegister::create($payRegData);
                        $insertCount++;
                    } elseif ($checkedStatus == 1) {
                        $payRegister = PayRegister::updateOrCreate(
                            ['employee_id' => $employeeId, 'monthly_start_date' => $startingDate],
                            $payRegData
                        );
                        $updateCount++;
                    }

                    if (!$payRegister) {
                        return back()->with('error', "PayRegister insert/update failed for employee ID: $employeeId");
                    }

                    $subPayRegData['employee_id'] = $employeeId;
                    $subPayRegData['pay_reg_id'] = $payRegister->pay_reg_id;
                    $subPayRegData['branch_entity_id'] = $branchEntityId;
                    $subPayRegData['created_at'] = $timestamp;
                    $subPayRegData['updated_at'] = $timestamp;

                    if ($checkedStatus == 2) {
                        $insertSubPayRegRecords[] = $subPayRegData;
                    } elseif ($checkedStatus == 1) {
                        SubPayReg::updateOrInsert(
                            ['employee_id' => $employeeId, 'pay_reg_id' => $payRegister->pay_reg_id],
                            $subPayRegData
                        );
                    }
                }

                // Bulk insert
                if (!empty($insertSubPayRegRecords)) {
                    SubPayReg::insert($insertSubPayRegRecords);
                }

                // Step 8: Handle unmatched employees report
                $user = User::find($userId);
                $email = optional($user)->email;

                $filteredResults = array_filter($comparisonResults, fn($r) =>
                    in_array($r['status'], ['DuplicateEmployeeFound', 'EmployeeNotFound', 'MissingEmployee'])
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
                        } else {
                            \Log::error("Excel file not found at expected path: $excelPath");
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
                    } else {
                        \Log::error("Failed to create ZIP file: $zipPath");
                    }

                    if (!empty($email) && file_exists($zipPath)) {
                        Mail::raw("PayReg upload completed successfully.\nInserted records: $insertCount\nUpdated records: $updateCount.\n\nFind attached the unmatched employee report and documents.", function ($message) use ($zipPath, $email) {
                            $message->to($email)
                                    ->subject('PayReg Upload Successfully – Unmatched Employee Report Found')
                                    ->attach($zipPath);
                        });

                        // Cleanup Excel file after mailing
                        if (file_exists($excelPath)) {
                            unlink($excelPath);
                        }

                        // Optional: delete the ZIP file too
                        // if (file_exists($zipPath)) {
                        //     unlink($zipPath);
                        // }
                    } else {
                        \Log::warning('Email not sent. Either user email is missing or ZIP file not found.', [
                            'email' => $email,
                            'zip_exists' => file_exists($zipPath),
                        ]);
                    }
                } else {
                    // ✅ Email summary if no unmatched employees
                    if (!empty($email)) {
                        Mail::raw("PayReg upload completed successfully.\nInserted records: $insertCount\nUpdated records: $updateCount.", function ($message) use ($email) {
                            $message->to($email)
                                    ->subject('PayReg Upload Success');
                        });
                    }
                }
            }
        }



    // public function processUpload(Request $request)
    //    {
          
    //     // Step 1: Validate the incoming file upload request
    //     $this->validateUploadRequest($request);
    
    //     // Step 2: Process the uploaded file and format the data
    //     $formattedData = $this->handleFileProcessing($request);
    //         if (!empty($formattedData['error'])) {
    //             return back()->with('error', $formattedData['error']);
    //         }
    //         if (empty($formattedData['data'])) {
    //             return back()->with('error', 'Uploaded file is  empty or invalid.');
    //         }


    //     // Step 3: Retrieve employees associated with the branch
    //     $employees = $this->getEmployeesByBranch($request); // This returns a Collection of employees
    //     // Step 4: Compare the formatted data with existing employees
    //     $result = $this->compareEmployees($formattedData['data'], $employees);

    //     if ($result['error']) {
    //         return redirect()->back()->with('error', $result['message']);
    //     }
        
    //     $comparisonResults = $result['data'];
    
    //     // Separate matched employees based on status
    //     $matchedResults = array_filter($comparisonResults, fn($result) => $result['status'] === 'EmployeeFound');

    //     // Step 5: Check if the payReg can be uploaded based on the comparison
    //     $payCheck = $this->isPayregUploadAllowed($formattedData, $employees, $matchedResults);
    //     if (!empty($payCheck['error'])) {
    //         return back()->with('error', $payCheck['error']);
    //     }


    //     // This will throw error if any formula is found
    //         $this->abortIfFormulaFound($payCheck['data']);

    //         // Safe to continue only if no formula
    //         $validEmployees = collect($payCheck['data'])->filter(function ($emp) {
    //             return in_array($emp['checkedstatus'], [1, 2]);
    //         });

        
    //     if ($validEmployees->isNotEmpty()) {
    //         $branchEntityId = $employees->first()->company_branch_id ?? null;
    //         $startingDate   = $formattedData['start_date'] ?? null;
    //         $endingDate     = $formattedData['end_date'] ?? null;
    //         $timestamp      = now();
        
    //         $insertSubPayRegRecords = [];
        
    //         foreach ($validEmployees as $emp) {
    //             $employeeId = $emp['emp_company_job_id'] ?? null;
    //             $checkedStatus = $emp['checkedstatus'];
        
    //             // Remove unnecessary fields
    //             unset($emp['checkedstatus'], $emp['status'], $emp['emp_company_job_id']);
        
    //             // Filter fields that match SubPayReg fillable columns
    //             $subPayRegColumns = (new SubPayReg())->getFillable();
    //             $subPayRegData = Arr::only($emp, $subPayRegColumns);
        
    //             // Common fields for PayRegister
    //             $payRegData = [
    //                 'employee_id'        => $employeeId,
    //                 'monthly_start_date' => $startingDate,
    //                 'monthly_end_date'   => $endingDate,
    //                 'branch_entity_id'   => $branchEntityId,
    //                 'updated_at'         => $timestamp,
    //                 'created_at'         => $timestamp,
    //             ];
        
    //             if ($checkedStatus == 2) {
    //                 // Insert new PayRegister
    //                 $payRegister = PayRegister::create($payRegData);
    //             } elseif ($checkedStatus == 1) {
    //                 // Update or Insert PayRegister
    //                 $payRegister = PayRegister::updateOrCreate(
    //                     ['employee_id' => $employeeId, 'monthly_start_date' => $startingDate],
    //                     $payRegData
    //                 );
    //             }
        
    //             if (!$payRegister) {
    //                 return back()->with('error', "PayRegister insert/update failed for employee ID: $employeeId");
    //             }
        
    //             // Prepare SubPayReg data
    //             $subPayRegData['employee_id']      = $employeeId;
    //             $subPayRegData['pay_reg_id']       = $payRegister->pay_reg_id;
    //             $subPayRegData['branch_entity_id'] = $branchEntityId;
    //             $subPayRegData['created_at']       = $timestamp;
    //             $subPayRegData['updated_at']       = $timestamp;
        
    //             if ($checkedStatus == 2) {
    //                 // Collect for bulk insert
    //                 $insertSubPayRegRecords[] = $subPayRegData;
    //             } elseif ($checkedStatus == 1) {
    //                 // Update or Insert SubPayReg
    //                 SubPayReg::updateOrInsert(
    //                     ['employee_id' => $employeeId, 'pay_reg_id' => $payRegister->pay_reg_id],
    //                     $subPayRegData
    //                 );
    //             }
    //         }
        
    //         // Bulk insert all new SubPayReg entries
    //         if (!empty($insertSubPayRegRecords)) {
    //             SubPayReg::insert($insertSubPayRegRecords);
    //         }
    //     } else {
    //         return back()->with('error', 'Uploaded file is empty or invalid.');
    //     }
        
    //     // Step 6 & 7: Export employees with checkedstatus == 1 (already have payReg) and handle unmatched records
    //    //  $employeesWithAttendance = collect($payCheck['data'])->where('checkedstatus', 1);
    //     $filteredResults = array_filter($comparisonResults, fn($r) => in_array($r['status'], ['DuplicateEmployeeFound', 'EmployeeNotFound', 'MissingEmployee']));
    //     // $employeesWithAttendance->isNotEmpty() || 
    //     if (!empty($filteredResults)) {
    //         // Prepare export data
    //         $exportData = [['S.No', 'EMPLOYEE_ID', 'Status']]; // Header row
    
    //         // Add already uploaded employees
    //         // foreach ($employeesWithAttendance as $index => $emp) {
    //         //     $exportData[] = [$index + 1, $emp['EMPLOYEE_ID'] ?? 'N/A', 'Already has PayReg'];
    //         // }
    
    //         // // Add unmatched records
    //          foreach ($filteredResults as $index => $r) {
    //              $exportData[] = [count($exportData), $r['EMPLOYEE_ID'] ?? 'N/A', $r['status']];
    //          }
    
    //         // Store export data in session
    //         session()->put('exportData', $exportData);
    
    //         // Return response with success and warnings
    //         return back()->with([
    //             'success' => 'Data successfully inserted for matched employees only.',
    //             'danger'  => 'Some employees already have PayReg, and others are unmatched or duplicate. Please review the export data.'
    //         ]);
    //     }
    
    //     // Step 8: If all records are successfully matched, confirm the upload
    //     return back()->with('success', 'Pay Reg data successfully uploaded for all matched employees.');
    // }
    
    
    
    
        private function validateUploadRequest(Request $request)
        {
            $request->validate([
                'file' => 'required|mimes:csv,xlsx,xls|max:2048',
                'companySelect' => 'required',
                'entitySelect' => 'required',
                'branchSelect' => 'required',
                'date_range' => [
                    'required',
                    function ($attribute, $value, $fail) {
                        if (count(explode(' - ', str_replace(' to ', ' - ', $value))) !== 2) {
                            $fail('Invalid date range format. Use "dd-mm-yyyy - dd-mm-yyyy".');
                        }
                    }
                ]
            ]);
        }
        
        /**
         * Handles file processing, validation, and comparison.
         */
         
      private function handleFileProcessing( Request $request)
            {
                $uploadsheet = $request['file'] ?? [];

                if (empty($uploadsheet)) {
                    return ['error' => 'Uploaded file is empty'];
                }

                // Parse selected date range
                [$selectedstartDate, $selectedendDate] = explode(' - ', str_replace(' to ', ' - ', $request['date_range']));
                $selectedstartDate = Carbon::parse($selectedstartDate)->format('Y-m-d');
                $selectedendDate = Carbon::parse($selectedendDate)->format('Y-m-d');

                // Fetch required headers from ContentRegister
                $contentRegister = ContentRegister::where('page_name', 'pay-register')
                    ->where('is_active', '1')
                    ->value('header_details');

                if (!$contentRegister) {
                    return ['error' => 'No active payReg register found'];
                }

                // Decode headers and filter required ones
                $requiredHeaders = array_keys(
                    collect(json_decode($contentRegister, true))
                        ->filter(fn($v) => $v === 'required')
                        ->all()
                );

                if (empty($requiredHeaders)) {
                    return ['error' => 'No required headers found in the register'];
                }

                // Extract headers from the uploaded file
                if (!empty($uploadsheet) && is_array($uploadsheet[0])) {
                    $uploadedHeaders = array_map('trim', $uploadsheet[0]);
                } else {
                    return ['error' => 'Invalid or missing header row in uploaded file'];
                }

                $missingHeaders = array_diff($requiredHeaders, $uploadedHeaders);
                if ($missingHeaders) {
                    return ['error' => 'Missing required headers: ' . implode(', ', $missingHeaders)];
                }

                // Process data rows (skip header)
                $processedData = array_map(
                    fn($row) => array_combine($uploadedHeaders, $row),
                    array_slice($uploadsheet, 1)
                );

                return [
                    'start_date' => $selectedstartDate,
                    'end_date' => $selectedendDate,
                    'data' => $processedData
                ];
            }

      private function getEmployeesByBranch($request)
        {
            $employees = DB::table('emp_company_table as ec')
                ->join('employee_personal_details as ep', 'ec.employee_personal_id', '=', 'ep.emp_per_id')
                ->join('company_branch as cb', 'ec.company_branch_id', '=', 'cb.branch_entity_id')
                ->join('emp_jobs_dept_detail as ej', 'ec.employee_personal_id', '=', 'ej.employee_personal_id')
                ->join('emp_work_location as ewk', 'ec.employee_personal_id', '=', 'ewk.employee_personal_id')
                ->leftJoin('states as sta', 'ewk.working_state', '=', 'sta.id')
                ->leftJoin('cityes as city', 'ewk.working_city', '=', 'city.id')
                ->leftJoin('department as ed', 'ed.department_id', '=', 'ej.department')
                ->leftJoin('designation as des', 'des.designation_id', '=', 'ej.designation')
                ->where([
                    ['ec.company_id', '=', $request['companySelect']],
                    ['ec.company_entity_id', '=', $request['entitySelect']],
                    ['ec.company_branch_id', '=', $request['branchSelect']],
                ])
                ->select(
                    'ec.emp_comapny_job_id',
                    'ec.employee_id',
                    'ec.company_branch_id',
                    'cb.branch_name',
                    'ed.department_name',
                    'sta.state_name',
                    'city.city_name'
                )
                ->get()
                ->keyBy('employee_id');

            return $employees;
        }

        private function compareEmployees(array $uploadedData, $employees)
        {
            $comparisonResults = [];
            $processedEmployeeIds = [];

            // Remove completely empty rows
            $uploadedData = array_filter($uploadedData, function ($row) {
                return array_filter($row, fn($value) => !is_null($value) && $value !== '') !== [];
            });

            foreach ($uploadedData as $row) {
                // Convert keys to uppercase
                $row = array_change_key_case($row, CASE_UPPER);

                // ✅ Skip completely empty rows
                if (collect($row)->filter(fn($v) => trim((string)$v) !== '')->isEmpty()) {
                    continue;
                }

                // Clean and normalize EMPLOYEE_ID
                $employeeIdRaw = $row['EMPLOYEE_ID'] ?? '';
                $employeeId = trim(preg_replace('/\s+/', ' ', $employeeIdRaw));

                // If EMPLOYEE_ID is missing after cleanup
                if ($employeeId === '') {
                    $comparisonResults[] = array_merge($row, ['status' => 'MissingEmployeeID']);
                    continue;
                }

                // ✅ Format date fields including Excel numeric dates
                $dateFields = [
                    'DATE_OF_PAYMENT',
                    'SAL_ADV_DATE',
                    // Add more if needed
                ];

                foreach ($dateFields as $field) {
                    if (!empty($row[$field])) {
                        try {
                            $rawValue = trim($row[$field]);

                            // Check for numeric Excel serial date
                            if (is_numeric($rawValue)) {
                                $row[$field] = Carbon::createFromDate(1900, 1, 1)
                                    ->addDays($rawValue - 2) // Excel offset correction
                                    ->format('Y-m-d');
                            } else {
                                // Try parsing common string formats
                                $formats = ['d-m-Y', 'd/m/Y', 'Y-m-d'];
                                $parsed = null;

                                foreach ($formats as $format) {
                                    try {
                                        $parsed = Carbon::createFromFormat($format, $rawValue);
                                        break;
                                    } catch (\Exception $e) {
                                        continue;
                                    }
                                }

                                $row[$field] = $parsed ? $parsed->format('Y-m-d') : null;
                            }
                        } catch (\Exception $e) {
                            $row[$field] = null;
                        }
                    }
                }

                // Handle duplicates
                if (in_array($employeeId, $processedEmployeeIds)) {
                    $comparisonResults[] = array_merge($row, ['status' => 'DuplicateEmployeeFound']);
                    continue;
                }

                $processedEmployeeIds[] = $employeeId;

                // Check if employee exists
                $employee = $employees->firstWhere('employee_id', $employeeId);
                if ($employee) {
                    $comparisonResults[] = array_merge(
                        $row,
                        [
                            'emp_company_job_id' => $employee->emp_comapny_job_id ?? null,
                            'status' => 'EmployeeFound'
                        ]
                    );
                } else {
                    $comparisonResults[] = array_merge($row, ['status' => 'EmployeeNotFound']);
                }
            }

            return ['error' => false, 'data' => $comparisonResults];
        }
    
      private function isPayregUploadAllowed(array $formattedData, $employees, $matchedResults)
            {
                if (empty($formattedData['start_date']) || empty($formattedData['end_date'])) {
                    return ['status' => false, 'message' => 'Missing required data.'];
                }

                $employeeIds = collect($matchedResults)->pluck('emp_company_job_id')->toArray();

                // Fetch employee IDs with attendance
                $attendedEmployeeIds = DB::table('monthly_attendance_records')
                    ->whereBetween('monthly_start_date', [$formattedData['start_date'], $formattedData['end_date']])
                    ->whereIn('employee_id', $employeeIds)
                    ->pluck('employee_id')
                    ->toArray();

                if (empty($attendedEmployeeIds)) {
                    return [
                        'error' => "No attendance records found for any of the selected employees between {$formattedData['start_date']} and {$formattedData['end_date']}."
                    ];
                }
                // Fetch conflicting employees in PayRegister
                $conflictingEmployees = PayRegister::whereIn('employee_id', $attendedEmployeeIds)
                    ->where(function ($query) use ($formattedData) {
                        $query->whereBetween('monthly_start_date', [$formattedData['start_date'], $formattedData['end_date']])
                            ->orWhereBetween('monthly_end_date', [$formattedData['start_date'], $formattedData['end_date']])
                            ->orWhere(function ($query) use ($formattedData) {
                                $query->where('monthly_start_date', '<=', $formattedData['start_date'])
                                    ->where('monthly_end_date', '>=', $formattedData['end_date']);
                            })
                            ->orWhere(function ($query) use ($formattedData) {
                                $query->where('monthly_start_date', '>=', $formattedData['start_date'])
                                    ->where('monthly_end_date', '<=', $formattedData['end_date']);
                            });
                    })
                    ->pluck('employee_id')
                    ->toArray();

                // Mark each matched result with proper status
                $updatedMatchedResults = collect($matchedResults)->map(function ($item) use ($attendedEmployeeIds, $conflictingEmployees) {
                    $empId = $item['emp_company_job_id'];

                    if (!in_array($empId, $attendedEmployeeIds)) {
                        $status = 3; // No attendance
                    } elseif (in_array($empId, $conflictingEmployees)) {
                        $status = 1; // Conflict
                    } else {
                        $status = 2; // No conflict
                    }

                    return array_merge($item, ['checkedstatus' => $status]);
                });

                return [
                    'message' => "PayReg check completed.",
                    'data' => $updatedMatchedResults->toArray()
                ];
            }

            private function abortIfFormulaFound(array $data)
        {
            $columnsWithFormula = [];

            foreach ($data as $emp) {
                foreach ($emp as $column => $value) {
                    if (is_string($value) && Str::startsWith($value, '=')) {
                        $columnsWithFormula[] = $column;
                    }
                }
            }

            if (!empty($columnsWithFormula)) {
                $uniqueColumns = array_unique($columnsWithFormula);
                $columnList = implode(', ', $uniqueColumns);
                // Throw error immediately
                abort(
                    redirect()->back()->with('error', "❌ Formula detected in the following column(s): $columnList")
                );
            }
        }


}
    
