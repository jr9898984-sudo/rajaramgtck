<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRegister;
use App\Models\ContentRegister;
use Carbon\Carbon;
use DateTime;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\DailyAttendanceRegister;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\S3FileUploadController;
use App\Http\Controllers\AllPdfGenrationForms;



use Illuminate\Support\Facades\Mail;
use ZipArchive;
use App\Exports\UnmatchedEmployeesExport;

use Carbon\CarbonPeriod;
use Illuminate\Http\JsonResponse;

use App\Models\UnpaidAccumulation;

use App\Models\StateWiseAllForms;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;
use App\Jobs\ProcessUploader;
use App\Jobs\ProcessUploadFinalSteps;
use Illuminate\Support\Str;
use App\Models\MonthlyAttendanceRecord;



class AttendanceController extends Controller
{

        protected $S3FileUploadController;

          public function __construct(S3FileUploadController $S3FileUploadController, AllPdfGenrationForms $AllPdfGenrationForms)
    {
        // Initialize both controllers
        $this->S3FileUploadController = $S3FileUploadController;
        $this->AllPdfGenrationForms = $AllPdfGenrationForms;

    }


           public function processUpload( $filePath, $formData, $userId)
                {

            $fullPath = public_path('storage/' . $filePath);

            if (!file_exists($fullPath)) {
                throw new \Exception("File not found at path: $fullPath");
            }

            // Read all sheets data from Excel file
            $allSheetsData = Excel::toArray([], $fullPath);

            // Flatten all sheets rows into a single array of rows
            $data = collect($allSheetsData)->flatten(1)->toArray();

                    // $request = ([
                    //     'file' => $data,
                    //     'companySelect' => $formData['companySelect'],
                    //     'entitySelect' => $formData['entitySelect'],
                    //     'branchSelect' => $formData['branchSelect'],
                    //     'date_range' => $formData['date_range'],
                    // ]);

                     $request = Request::create('', 'POST', [
                                    'file'          => $data,
                                    'companySelect' => $formData['companySelect'],
                                    'entitySelect'  => $formData['entitySelect'],
                                    'branchSelect'  => $formData['branchSelect'],
                                    'date_range'    => $formData['date_range'],
                                ]);



                    // Step 1: Validate and process uploaded file
                    $formattedData = $this->handleFileProcessing($request);
                    if (!empty($formattedData['error'])) {
                        return back()->with('error', $formattedData['error']);
                    }


                    if (empty($formattedData['data'])) {
                        return back()->with('error', 'Uploaded file is empty or invalid.');
                    }

                    // Step 2: Match employees
                    $employees = $this->getEmployeesByBranch($request);
                    $comparisonResults = $this->compareEmployees($formattedData['data'], $employees);
                    $matchedResults = array_filter($comparisonResults, fn($r) => $r['status'] === 'EmployeeFound');
                    // Step 3: Attendance eligibility check
                    $attendanceCheck = $this->isAttendanceUploadAllowed($formattedData, $matchedResults);
                    $validEmployees = collect($attendanceCheck['data'])->filter(fn($emp) =>
                        isset($emp['checkedstatus']) && in_array($emp['checkedstatus'], [1, 2])
                    );

                    if ($validEmployees->isEmpty()) {
                        return back()->with('error', 'No valid attendance records to insert or update.');
                    }

                    // Step 4: Date normalization
                    $startingDate = Carbon::parse($formattedData['start_date'])->format('Y-m-d');
                    $endingDate   = Carbon::parse($formattedData['end_date'])->format('Y-m-d');

                    $monthlyColumns = [
                        'eages_fixed_including_vda', 'absent', 'present', 'leaves', 'holiday',
                        'no_of_payable_days', 'total_ot_hours_worked', 'carry_forward_leave', 'remarks',
                        'ot_from_time', 'ot_to_time', 'date_of_application', 'date_of_application_status',
                        'leave_due_at_beginning_of_year', 'is_active'
                    ];

                    $insertCount = 0;
                    $updateCount = 0;

                    // Step 5: Insert or update monthly attendance
                    foreach ($validEmployees as $result) {
                        $employeeId = $result['emp_company_job_id'] ?? null;
                        $branchEntityId = $request->branchSelect ?? null;

                        if (!$employeeId || !$startingDate || !$endingDate || !$branchEntityId) {
                            logger("Skipped: Missing required fields - EmpID: $employeeId");
                            continue;
                        }

                        $normalized = collect($result)->mapWithKeys(fn($v, $k) => [strtolower($k) => $v])->toArray();

                        $record = [
                            'employee_id'        => $employeeId,
                            'branch_entity_id'   => $branchEntityId,
                            'monthly_start_date' => $startingDate,
                            'monthly_end_date'   => $endingDate,
                            'updated_at'         => now(),
                        ];

                        foreach ($monthlyColumns as $column) {
                            if (isset($normalized[$column])) {
                                $record[$column] = $normalized[$column];
                            }
                        }

                        if ($result['checkedstatus'] == 1) {
                            DB::table('monthly_attendance_records')
                                ->where('employee_id', $employeeId)
                                ->where('branch_entity_id', $branchEntityId)
                                ->where('monthly_start_date', $startingDate)
                                ->where('monthly_end_date', $endingDate)
                                ->update($record);
                            $updateCount++;
                        } elseif ($result['checkedstatus'] == 2) {
                            $record['created_at'] = now();
                            DB::table('monthly_attendance_records')->insert($record);
                            $insertCount++;
                        }
                    }

                    // Step 6: Insert or update daily attendance
                    foreach ($validEmployees as $employee) {
                        $employeeId = isset($employee['emp_company_job_id']) ? (int)$employee['emp_company_job_id'] : null;
                        if (!$employeeId) continue;

                        foreach ($employee as $key => $value) {
                            if (!preg_match('/^\d{2}-\d{2}-\d{4}$/', $key)) continue;

                            $date = Carbon::createFromFormat('d-m-Y', $key)->format('Y-m-d');
                            if ($date < $startingDate || $date > $endingDate) continue;

                            $existing = DailyAttendanceRegister::where('employee_id', $employeeId)
                                ->where('attendance_date', $date)
                                ->first();

                            if ($existing) {
                                $existing->update([
                                    'attendance_status' => $value,
                                    'updated_at'        => now(),
                                ]);
                            } else {
                                DailyAttendanceRegister::create([
                                    'employee_id'        => $employeeId,
                                    'attendance_date'    => $date,
                                    'attendance_status'  => $value,
                                    'created_at'         => now(),
                                    'updated_at'         => now(),
                                ]);
                            }
                        }
                    }

                    // // Step 7: Generate PDF & Save to S3
                    // $branchId = $request->branchSelect;
                    // $stateId = DB::table('company_branch')
                    //     ->where('branch_entity_id', $branchId)
                    //     ->value('branch_state_id');

                    // $fromdate = $startingDate;
                    // $todate   = $endingDate;

                    // $response = $this->collectPdfGenerate($stateId, $branchId, $fromdate, $todate);
                    // $pdfUrl = $response->getData()->url;
                    // $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');

                    // $formType = 'monthly_attendance';
                    // $existingPdf = DB::table('pdf_registrations')
                    //     ->where('branch_id', $branchId)
                    //     ->where('formtype', $formType)
                    //     ->whereDate('formdate', $fromdate)
                    //     ->whereDate('todate', $todate)
                    //     ->first();

                    // $registrationData = [
                    //     'branch_id'       => $branchId,
                    //     'formtype'        => $formType,
                    //     'registered_url'  => $pdfPath,
                    //     'state_id'        => $stateId,
                    //     'formdate'        => $fromdate,
                    //     'todate'          => $todate,
                    //     'is_active'       => 1,
                    //     'updated_at'      => now(),
                    // ];

                    // if ($existingPdf) {
                    //     DB::table('pdf_registrations')
                    //         ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
                    //         ->update($registrationData);
                    // } else {
                    //     $registrationData['created_at'] = now();
                    //     DB::table('pdf_registrations')->insert($registrationData);
                    // }

                    // // Step 8: Export unmatched/duplicate employees
                    // $filteredResults = array_filter($comparisonResults, fn($r) =>
                    //     in_array($r['status'], ['DuplicateEmployeeFound', 'EmployeeNotFound', 'MissingEmployee'])
                    // );

                    // if (!empty($filteredResults)) {
                    //     $exportData = [['S.No', 'EMPLOYEE_ID', 'Status']];
                    //     foreach ($filteredResults as $index => $r) {
                    //         $exportData[] = [$index + 1, $r['EMPLOYEE_ID'] ?? 'N/A', $r['status']];
                    //     }

                    //     // Save Excel
                    //     $fileName = 'unmatched_employees_' . now()->format('Ymd_His') . '.xlsx';
                    //     Excel::store(new UnmatchedEmployeesExport($exportData), $fileName, 'local');

                    //     // Zip the Excel file
                    //     $zipFileName = 'unmatched_employees_' . now()->format('Ymd_His') . '.zip';
                    //     $zipPath = storage_path("app/$zipFileName");

                    //     $zip = new ZipArchive;
                    //     if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
                    //         $zip->addFile(storage_path("app/$fileName"), $fileName);
                    //         $zip->close();
                    //     }

                    //     // Send to logged-in user
                    //     $email = optional($request->user())->email;
                    //     if (!empty($email)) {
                    //         Mail::raw('Please find attached the unmatched employee report.', function ($message) use ($zipPath, $email) {
                    //             $message->to($email)
                    //                     ->subject('Unmatched Employee Report')
                    //                     ->attach($zipPath);
                    //         });
                    //     }

                    //     return back()->with([
                    //         'success' => "$insertCount records inserted, $updateCount records updated.",
                    //         'danger'  => 'Some employees were unmatched or duplicate. A report has been emailed.',
                    //     ]);
                    // }

                    // // Step 9: Send success email if all matched
                    // $email = optional($request->user())->email;
                    // if (!empty($email)) {
                    //     Mail::raw("Attendance upload completed successfully.\nInserted records: $insertCount\nUpdated records: $updateCount.", function ($message) use ($email) {
                    //         $message->to($email)
                    //                 ->subject('Attendance Upload Success');
                    //     });
                    // }

                    return back()->with('success', "$insertCount records inserted, $updateCount records updated successfully. A confirmation email has been sent.");
            }
            
    
//    public function processUpload(Request $request)
//     {
//         $userId = optional($request->user())->id;
//         $email = optional($request->user())->email;

//         // Step 1: Validate and handle file upload
//         $this->validateUploadRequest($request);
//         $formattedData = $this->handleFileProcessing($request);

//         if (!empty($formattedData['error'])) {
//             return back()->with('error', $formattedData['error']);
//         }

//         if (empty($formattedData['data'])) {
//             return back()->with('error', 'Uploaded file is empty or invalid.');
//         }

//         // Step 2: Match employees
//         $employees = $this->getEmployeesByBranch($request);
//         $comparisonResults = $this->compareEmployees($formattedData['data'], $employees);
//         $matchedResults = array_filter($comparisonResults, fn($r) => $r['status'] === 'EmployeeFound');

//         // Step 3: Attendance eligibility check
//         $attendanceCheck = $this->isAttendanceUploadAllowed($formattedData, $matchedResults);

//         $validEmployees = collect($attendanceCheck['data'])->filter(function ($emp) {
//             return isset($emp['checkedstatus']) && in_array($emp['checkedstatus'], [1, 2]);
//         });

//         if ($validEmployees->isEmpty()) {
//             return back()->with('error', 'No valid attendance records to insert or update.');
//         }

//         // Step 4: Save data to temp file
//         $tempFileName = 'attendance_upload_' . Str::uuid() . '.json';
//         $data = [
//             'formattedData' => $formattedData,
//             'comparisonResults' => $comparisonResults,
//             'validEmployees' => $validEmployees->values()->all(),
//             'branchId' => $request->branchSelect,
//             'email' => $email,
//         ];
//         Storage::disk('local')->put("attendance_temp/{$tempFileName}", json_encode($data));

//         // Step 5: Dispatch uploader job
//         ProcessUploader::dispatch($tempFileName, $request->branchSelect, $email);

//         // Step 6: Dispatch final steps job
//         ProcessUploadFinalSteps::dispatch($tempFileName);

//         return back()->with('success', 'Upload started. It is being processed in the background.');
//     }




            //     public function processUploadold(Request $request)
            //     {
            //         // Step 1: Validate and process uploaded file
            //         $this->validateUploadRequest($request);
            //         $formattedData = $this->handleFileProcessing($request);
            //         if (!empty($formattedData['error'])) {
            //             return back()->with('error', $formattedData['error']);
            //         }

            //         if (empty($formattedData['data'])) {
            //             return back()->with('error', 'Uploaded file is empty or invalid.');
            //         }

            //         // Step 2: Match employees
            //         $employees = $this->getEmployeesByBranch($request);
            //         $comparisonResults = $this->compareEmployees($formattedData['data'], $employees);
            //         $matchedResults = array_filter($comparisonResults, fn($r) => $r['status'] === 'EmployeeFound');

            //         // Step 3: Attendance eligibility check
            //         $attendanceCheck = $this->isAttendanceUploadAllowed($formattedData, $matchedResults);
            //         $validEmployees = collect($attendanceCheck['data'])->filter(fn($emp) =>
            //             isset($emp['checkedstatus']) && in_array($emp['checkedstatus'], [1, 2])
            //         );

            //         if ($validEmployees->isEmpty()) {
            //             return back()->with('error', 'No valid attendance records to insert or update.');
            //         }

            //         // Step 4: Date normalization
            //         $startingDate = Carbon::parse($formattedData['start_date'])->format('Y-m-d');
            //         $endingDate   = Carbon::parse($formattedData['end_date'])->format('Y-m-d');

            //         $monthlyColumns = [
            //             'eages_fixed_including_vda', 'absent', 'present', 'leaves', 'holiday',
            //             'no_of_payable_days', 'total_ot_hours_worked', 'carry_forward_leave', 'remarks',
            //             'ot_from_time', 'ot_to_time', 'date_of_application', 'date_of_application_status',
            //             'leave_due_at_beginning_of_year', 'is_active'
            //         ];

            //         $insertCount = 0;
            //         $updateCount = 0;

            //         // Step 5: Insert or update monthly attendance
            //         foreach ($validEmployees as $result) {
            //             $employeeId = $result['emp_company_job_id'] ?? null;
            //             $branchEntityId = $request->branchSelect ?? null;

            //             if (!$employeeId || !$startingDate || !$endingDate || !$branchEntityId) {
            //                 logger("Skipped: Missing required fields - EmpID: $employeeId");
            //                 continue;
            //             }

            //             $normalized = collect($result)->mapWithKeys(fn($v, $k) => [strtolower($k) => $v])->toArray();

            //             $record = [
            //                 'employee_id'        => $employeeId,
            //                 'branch_entity_id'   => $branchEntityId,
            //                 'monthly_start_date' => $startingDate,
            //                 'monthly_end_date'   => $endingDate,
            //                 'updated_at'         => now(),
            //             ];

            //             foreach ($monthlyColumns as $column) {
            //                 if (isset($normalized[$column])) {
            //                     $record[$column] = $normalized[$column];
            //                 }
            //             }

            //             if ($result['checkedstatus'] == 1) {
            //                 DB::table('monthly_attendance_records')
            //                     ->where('employee_id', $employeeId)
            //                     ->where('branch_entity_id', $branchEntityId)
            //                     ->where('monthly_start_date', $startingDate)
            //                     ->where('monthly_end_date', $endingDate)
            //                     ->update($record);
            //                 $updateCount++;
            //             } elseif ($result['checkedstatus'] == 2) {
            //                 $record['created_at'] = now();
            //                 DB::table('monthly_attendance_records')->insert($record);
            //                 $insertCount++;
            //             }
            //         }

            //         // Step 6: Insert or update daily attendance
            //         foreach ($validEmployees as $employee) {
            //             $employeeId = isset($employee['emp_company_job_id']) ? (int)$employee['emp_company_job_id'] : null;
            //             if (!$employeeId) continue;

            //             foreach ($employee as $key => $value) {
            //                 if (!preg_match('/^\d{2}-\d{2}-\d{4}$/', $key)) continue;

            //                 $date = Carbon::createFromFormat('d-m-Y', $key)->format('Y-m-d');
            //                 if ($date < $startingDate || $date > $endingDate) continue;

            //                 $existing = DailyAttendanceRegister::where('employee_id', $employeeId)
            //                     ->where('attendance_date', $date)
            //                     ->first();

            //                 if ($existing) {
            //                     $existing->update([
            //                         'attendance_status' => $value,
            //                         'updated_at'        => now(),
            //                     ]);
            //                 } else {
            //                     DailyAttendanceRegister::create([
            //                         'employee_id'        => $employeeId,
            //                         'attendance_date'    => $date,
            //                         'attendance_status'  => $value,
            //                         'created_at'         => now(),
            //                         'updated_at'         => now(),
            //                     ]);
            //                 }
            //             }
            //         }

            //         // Step 7: Generate PDF & Save to S3
            //         $branchId = $request->branchSelect;
            //         $stateId = DB::table('company_branch')
            //             ->where('branch_entity_id', $branchId)
            //             ->value('branch_state_id');

            //         $fromdate = $startingDate;
            //         $todate   = $endingDate;

            //         $response = $this->collectPdfGenerate($stateId, $branchId, $fromdate, $todate);
            //         $pdfUrl = $response->getData()->url;
            //         $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');

            //         $formType = 'monthly_attendance';
            //         $existingPdf = DB::table('pdf_registrations')
            //             ->where('branch_id', $branchId)
            //             ->where('formtype', $formType)
            //             ->whereDate('formdate', $fromdate)
            //             ->whereDate('todate', $todate)
            //             ->first();

            //         $registrationData = [
            //             'branch_id'       => $branchId,
            //             'formtype'        => $formType,
            //             'registered_url'  => $pdfPath,
            //             'state_id'        => $stateId,
            //             'formdate'        => $fromdate,
            //             'todate'          => $todate,
            //             'is_active'       => 1,
            //             'updated_at'      => now(),
            //         ];

            //         if ($existingPdf) {
            //             DB::table('pdf_registrations')
            //                 ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
            //                 ->update($registrationData);
            //         } else {
            //             $registrationData['created_at'] = now();
            //             DB::table('pdf_registrations')->insert($registrationData);
            //         }

            //         // Step 8: Export unmatched/duplicate employees
            //         $filteredResults = array_filter($comparisonResults, fn($r) =>
            //             in_array($r['status'], ['DuplicateEmployeeFound', 'EmployeeNotFound', 'MissingEmployee'])
            //         );

            //         if (!empty($filteredResults)) {
            //             $exportData = [['S.No', 'EMPLOYEE_ID', 'Status']];
            //             foreach ($filteredResults as $index => $r) {
            //                 $exportData[] = [$index + 1, $r['EMPLOYEE_ID'] ?? 'N/A', $r['status']];
            //             }

            //             // Save Excel
            //             $fileName = 'unmatched_employees_' . now()->format('Ymd_His') . '.xlsx';
            //             Excel::store(new UnmatchedEmployeesExport($exportData), $fileName, 'local');

            //             // Zip the Excel file
            //             $zipFileName = 'unmatched_employees_' . now()->format('Ymd_His') . '.zip';
            //             $zipPath = storage_path("app/$zipFileName");

            //             $zip = new ZipArchive;
            //             if ($zip->open($zipPath, ZipArchive::CREATE) === TRUE) {
            //                 $zip->addFile(storage_path("app/$fileName"), $fileName);
            //                 $zip->close();
            //             }

            //             // Send to logged-in user
            //             $email = optional($request->user())->email;
            //             if (!empty($email)) {
            //                 Mail::raw('Please find attached the unmatched employee report.', function ($message) use ($zipPath, $email) {
            //                     $message->to($email)
            //                             ->subject('Unmatched Employee Report')
            //                             ->attach($zipPath);
            //                 });
            //             }

            //             return back()->with([
            //                 'success' => "$insertCount records inserted, $updateCount records updated.",
            //                 'danger'  => 'Some employees were unmatched or duplicate. A report has been emailed.',
            //             ]);
            //         }

            //         // Step 9: Send success email if all matched
            //         $email = optional($request->user())->email;
            //         if (!empty($email)) {
            //             Mail::raw("Attendance upload completed successfully.\nInserted records: $insertCount\nUpdated records: $updateCount.", function ($message) use ($email) {
            //                 $message->to($email)
            //                         ->subject('Attendance Upload Success');
            //             });
            //         }

            //         return back()->with('success', "$insertCount records inserted, $updateCount records updated successfully. A confirmation email has been sent.");
            // }

        public function getFirstActiveAttendanceForm($stateId)
            {
                $form = StateWiseAllForms::where([
                        ['state_id', '=', $stateId],
                        ['is_active', '=', 1],
                    ])
                    ->where('form_prefix', 'LIKE', '%_AR')
                    ->first();

                return $form;
            }


            
    /**
     * Transfer active AttendanceRegister records
     * into monthly_attendance_records and daily_attendance_register.
     */
        public function atttransferData()
        {
            // Remove max execution time limit to allow long-running process
            set_time_limit(0);

            try {
                // Process in chunks of 50 for performance
                AttendanceRegister::where('is_active', 1)
                    ->chunk(50, function ($attendanceChunk) {
                        foreach ($attendanceChunk as $item) {
                            $parsed = json_decode($item->emp_details, true);

                            if (!is_array($parsed)) {
                                continue; // skip if invalid
                            }

                            // Monthly attendance matching criteria
                            $monthlyMatch = [
                                'employee_id'         => $item->employee_id,
                                'branch_entity_id'    => $item->branch_entity_id,
                                'monthly_start_date'  => $item->monthly_start_date,
                                'monthly_end_date'    => $item->monthly_end_date,
                            ];

                            // Monthly attendance data
                            $monthlyData = [
                                'eages_fixed_including_vda'      => $parsed['EAGES_fIXED_INCLUDING_VDA'] ?? 0,
                                'absent'                         => $parsed['absent'] ?? 0,
                                'present'                        => $parsed['present'] ?? 0,
                                'leaves'                         => $parsed['leaves'] ?? 0,
                                'holiday'                        => $parsed['holiday'] ?? 0,
                                'no_of_payable_days'             => $parsed['NO_OF_PAYABLE_DAYS'] ?? 0,
                                'total_ot_hours_worked'          => $parsed['TOTAL_OT_HOURS_WORKED'] ?? 0,
                                'carry_forward_leave'            => $parsed['CARRY_FORWARD_LEAVE'] ?? 0,
                                'remarks'                        => $parsed['REMARKS'] ?? null,
                                'ot_from_time'                   => $parsed['ot_from_time'] ?? null,
                                'ot_to_time'                     => $parsed['ot_to_time'] ?? null,
                                'date_of_application'            => $parsed['date_of_application'] ?? null,
                                'date_of_application_status'     => $parsed['date_of_application_status'] ?? null,
                                'leave_due_at_beginning_of_year' => $parsed['leave_due_at_beginning_of_year'] ?? null,
                                'is_active'                      => 1,
                                'updated_at'                     => now(),
                            ];

                            $insertData = array_merge($monthlyMatch, $monthlyData, ['created_at' => now()]);

                            DB::table('monthly_attendance_records')->updateOrInsert($monthlyMatch, $insertData);

                            // Handle each daily attendance date (format: dd-mm-yyyy)
                            foreach ($parsed as $key => $value) {
                                if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $key)) {
                                    try {
                                        $date = Carbon::createFromFormat('d-m-Y', $key)->format('Y-m-d');

                                        DB::table('daily_attendance_register')->updateOrInsert(
                                            [
                                                'employee_id'     => $item->employee_id,
                                                'attendance_date' => $date,
                                            ],
                                            [
                                                'attendance_status' => $value,
                                                'created_at'        => now(),
                                                'updated_at'        => now(),
                                            ]
                                        );
                                    } catch (\Exception $e) {
                                        continue;
                                    }
                                }
                            }
                        }
                    });

                return response()->json([
                    'status'  => 'success',
                    'message' => 'Monthly and daily attendance transferred successfully.',
                ]);
            } catch (\Throwable $e) {
                return response()->json([
                    'status'  => 'error',
                    'message' => 'Processing failed: ' . $e->getMessage(),
                ], 500);
            }
        }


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
    
    private function handleFileProcessing(Request $request)
    {

        $uploadsheet = $request['file'] ?? [];

                if (empty($uploadsheet)) {
                    return ['error' => 'Uploaded file is empty'];
                }
       
        $databaserequiredHeaders = array_keys(collect(json_decode(ContentRegister::where('page_name', 'attendance-register')
            ->where('is_active', '1')->value('header_details'), true))
            ->filter(fn($v) => $v === 'required')->all());
    
        if (!$databaserequiredHeaders) {
            return ['error' => 'No active attendance register found'];
        }
    

            // Normalize Excel headers (remove numeric keys, trim, remove empty, lowercase)
            $excelrawHeaders = array_map('strtolower', array_filter(array_map('trim', $uploadsheet[0] ?? []), function ($header) {
                return !is_numeric($header) && !empty($header);
            }));
            
            $excelrawHeaders = array_filter(array_map('trim', $excelrawHeaders), fn($header) => $header !== '');
        // Normalize required headers too
        $databaserequiredHeaders = array_map('strtolower', $databaserequiredHeaders);

        // Compare: check required headers exist in Excel
        $missingHeaders = array_diff($databaserequiredHeaders, $excelrawHeaders);
        if (!empty($missingHeaders)) {
            return ['error' => 'Missing required headers in Excel: ' . implode(', ', $missingHeaders)];
        }

        
        [$selectedstartDate, $selectedendDate] = explode(' - ', str_replace(' to ', ' - ', $request->date_range));
        $selectedstartDate = Carbon::parse($selectedstartDate);
        $selectedendDate = Carbon::parse($selectedendDate);
    
        $expectedDates = collect(range(0, $selectedstartDate->diffInDays($selectedendDate)))
        ->map(fn($i) => $selectedstartDate->copy()->addDays($i)->format('d-m-Y'))
        ->all();

    
        $uploadedexceldatesOnly = collect($uploadsheet[0]);

        $onlyValidDates = $uploadedexceldatesOnly
            ->filter(function ($value) {
                return is_numeric($value) || strtotime($value);
            })
            ->map(function ($value) {
                try {
                    if (is_numeric($value)) {
                        return Carbon::instance(Date::excelToDateTimeObject($value))->format('d-m-Y');
                    } else {
                        return Carbon::parse($value)->format('d-m-Y');
                    }
                } catch (\Exception $e) {
                    return null;
                }
            })
            ->filter()
            ->values();
        
        $validDates = $onlyValidDates->toArray();

        // Convert expected dates to d-m-Y as well
        $expectedDatesFormatted = collect($expectedDates)->map(function ($date) {
            return Carbon::parse($date)->format('d-m-Y');
        })->toArray();

        // Now safely compare
        $missingDates = array_diff($expectedDatesFormatted, $validDates);

        if (!empty($missingDates)) {
            return ['error' => 'Missing required Dates: ' . implode(', ', $missingDates)];
        }

        
        $headers = array_shift($uploadsheet);
        return [
            'start_date' => $selectedstartDate->format('Y-m-d'),
            'end_date'   => $selectedendDate->format('Y-m-d'),
            'data'       => array_map(function ($row) use ($headers) {
                $rowData = array_combine($headers, $row);
                foreach ($rowData as $key => $value) {
                    if (is_numeric($key) && $key > 40000) {
                        $rowData[Carbon::createFromFormat('Y-m-d', '1899-12-30')->addDays($key)->format('d-m-Y')] = $value;
                        unset($rowData[$key]);
                    }
                }
                if (isset($rowData['D_O_J']) && is_numeric($rowData['D_O_J'])) {
                    $rowData['D_O_J'] = Carbon::createFromFormat('Y-m-d', '1899-12-30')->addDays($rowData['D_O_J'])->format('d-m-Y');
                }
    
                // Unset unwanted fields BEFORE returning the data
                unset(
                    $rowData['BRANCH_CODE'], 
                    $rowData['EMPLOYEE_NAME'], 
                    $rowData['ESI_NO'], 
                    $rowData['PF_NO'], 
                    // $rowData['EAGES_fIXED_INCLUDING_VDA'], 
                    // $rowData['ABSENT'], 
                    // $rowData['LEAVES'], 
                    // $rowData['PRESENT'], 
                    // $rowData['HD'], 
                    // $rowData['NO_OF_PAYABLE_DAYS']
                );
    
                return $rowData;
            }, $uploadsheet)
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
                ['ec.company_id', $request->input('companySelect')],
                ['ec.company_entity_id', $request->input('entitySelect')],
                ['ec.company_branch_id', $request->input('branchSelect')],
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

    // Trim all values first
    $uploadedData = array_map(function ($row) {
        return array_map(fn($value) => trim($value), $row);
    }, $uploadedData);

    // Remove rows where all values are empty
    $uploadedData = array_filter($uploadedData, function ($row) {
        return array_filter($row, fn($value) => $value !== '') !== [];
    });



    foreach ($uploadedData as &$row) {
        foreach (['OT_FROM_TIME', 'OT_TO_TIME'] as $timeField) {
            if (isset($row[$timeField]) && is_numeric($row[$timeField])) {
                $excelTime = (float) $row[$timeField]; // e.g., 0.75

                // Excel time is fraction of a 24-hour day
                $totalMinutes = round($excelTime * 24 * 60);

                $hours = floor($totalMinutes / 60);
                $minutes = $totalMinutes % 60;

                $carbonTime = Carbon::createFromTime($hours, $minutes);
                $row[$timeField] = $carbonTime->format('g:i A'); // Replace original field
            }
        }
    }
    unset($row);



    // Match employees
    foreach ($uploadedData as $row) {
        $employeeId = $row['EMPLOYEE_ID'] ?? null;
        $status = 'EmployeeNotFound';

        // Handle duplicates
        if ($employeeId) {
            if (in_array($employeeId, $processedEmployeeIds)) {
                $comparisonResults[] = array_merge($row, ['status' => 'DuplicateEmployeeFound']);
                continue;
            }
            $processedEmployeeIds[] = $employeeId;
        }

        // Find employee
        $employee = $employees->firstWhere('employee_id', $employeeId);
        if ($employee) {
            $status = 'EmployeeFound';
            $comparisonResults[] = array_merge(
                $row,
                [
                    'emp_company_job_id' => $employee->emp_comapny_job_id,
                    'status' => $status
                ]
            );
        } else {
            $comparisonResults[] = array_merge($row, ['status' => $status]);
        }
    }

    return $comparisonResults;
}


        private function isAttendanceUploadAllowed(array $formattedData,  $matchedResults)
            {
                if (empty($formattedData['start_date']) || empty($formattedData['end_date'])) {
                    return ['status' => false, 'message' => 'Missing required data.'];
                }

                // Extract employee IDs from matched results
                $employeeIds = collect($matchedResults)->pluck('emp_company_job_id');
                // Find conflicting employees in AttendanceRegister
                $conflictingEmployees = MonthlyAttendanceRecord::whereIn('employee_id', $employeeIds)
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
                ->pluck('employee_id');



                // Add status to each employee in matchedResults
                // Already has attendance -> 1, Can proceed with upload -> 2
                $updatedMatchedResults = collect($matchedResults)->map(function ($item) use ($conflictingEmployees) {
                    return array_merge($item, [
                        'checkedstatus' => in_array($item['emp_company_job_id'], $conflictingEmployees->toArray()) ? 1 : 2
                    ]);
                });

                return [
                    'message' => "Attendance check completed.",
                    'data' => $updatedMatchedResults->toArray() // Return full matchedResults with status field
                ];
            }

        public function olddataRead()
        {
            $attendanceData = AttendanceRegister::all();
            $dailyAttendanceRecords = [];

            foreach ($attendanceData as $employee) {
                $employeeId = $employee['employee_id'];
                $emp_details = json_decode($employee->emp_details);

                foreach ($emp_details as $key => $value) {
                    try {
                        $date = Carbon::parse($key);
                    } catch (\Exception $e) {
                        continue;
                    }

                    // Check if a record with the same employee_id, date, and status already exists
                    $exists = DailyAttendanceRegister::where('employee_id', $employeeId)
                                ->where('attendance_date', $date->format('Y-m-d'))
                                ->where('attendance_status', $value)
                                ->exists();

                    if (!$exists) {
                        $dailyAttendanceRecords[] = [
                            'employee_id'       => $employeeId,
                            'attendance_date'   => $date->format('Y-m-d'),
                            'attendance_status' => $value,
                            'created_at'        => now(),
                            'updated_at'        => now(),
                        ];
                    }
                }
            }

            if (!empty($dailyAttendanceRecords)) {
                // Use insert since we’ve already filtered duplicates
                DailyAttendanceRegister::insert($dailyAttendanceRecords);

                return redirect()->to('/attendance-month')->with('success', 'New daily attendance records inserted successfully.');
            } else {
                return redirect()->route('attendance-month')
                ->with('error', 'No new daily attendance records to insert. All entries already exist.');

            }
        }




    // public function collectPdfGenerate($stateId, $branchId, $fromDate, $toDate)
    //         {
    //             // Step 1: Fetch attendance data
    //             $dataFetched = $this->AllPdfGenrationForms->fetchAttendanceData('attendance', $branchId, $fromDate, $toDate);

    //             $detailsData = $dataFetched['attendanceData'];
    //             $dailyPCounts = $dataFetched['dailyPCounts'];
    //             $totalPayableDays = $dataFetched['totalPayableDays'];
    //             $salaryData = $dataFetched['salaryData'];
    //             $totalOtHours = $dataFetched['totalOtHours'];
    //             $totalLeaveCount = $dataFetched['totalLeaveCount'];
    //             $calculateTotalOvertime = $dataFetched['calculateTotalOvertime'];

    //             $employeeIds = $detailsData->pluck('emp_comapny_job_id')->toArray();
    //             $month = date('m', strtotime($fromDate));
    //             $year = date('Y', strtotime($fromDate));

    //             // Step 2: Create list of dates between fromDate and toDate
    //             $period = CarbonPeriod::create(Carbon::parse($fromDate), Carbon::parse($toDate));
    //             $dates = [];
    //             foreach ($period as $date) {
    //                 $dates[] = $date->format('Y-m-d');
    //             }

    //             // Step 3: Get daily attendance grouped by employee
    //             $dailyAttendance = DB::table('daily_attendance_register')
    //                 ->whereIn('employee_id', $employeeIds)
    //                 ->whereBetween('attendance_date', [$fromDate, $toDate])
    //                 ->orderBy('employee_id')
    //                 ->orderBy('attendance_date')
    //                 ->get()
    //                 ->groupBy('employee_id');

    //             // Step 4: Gender-wise count
    //             $maleCount = $detailsData->where('gender', 'male')->count();
    //             $femaleCount = $detailsData->where('gender', 'female')->count();

    //             // Step 5: Prepare view data
    //             $data = [
    //                 'details' => $detailsData,
    //                 'malecount' => $maleCount,
    //                 'femalecount' => $femaleCount,
    //                 'dates' => $dates,
    //                 'dailyAttendance' => $dailyAttendance,
    //                 'dailyPCounts' => $dailyPCounts,
    //                 'totalPayableDays' => $totalPayableDays,
    //                 'salaryData' => $salaryData,
    //                 'totalOtHours' => $totalOtHours,
    //                 'totalLeaveCount' => $totalLeaveCount,
    //                 'calculateTotalOvertime' => $calculateTotalOvertime,
    //             ];

    //             // Step 6: Get active attendance form
    //             $form = $this->getFirstActiveAttendanceForm($stateId);
    //             if (!$form) {
    //                 return back()->withErrors(['error' => 'No active forms found for this state.']);
    //             }

    //             // Step 7: Generate PDF view
    //             $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";
    //             $pdfContent = PDF::loadView($pdfViewName, $data)
    //                 ->setPaper('a1', 'landscape')
    //                 ->output();

    //             // Step 8: Define S3 path and filename
    //             $filename = 'monthly_attendance_' . $branchId . '_' . $year . '_' . $month . '.pdf';
    //             $folderPath = "state_{$stateId}/entity_{$branchId}/attendance_register/";

    //             // Step 9: Upload to S3
    //             $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
    //                 [
    //                     'content' => $pdfContent,
    //                     'foldername' => $folderPath,
    //                     'fileName' => $filename,
    //                     'document_type' => 'monthly_attendance',
    //                 ]
    //             ], 'Attdenceform', $branchId);



                
    //             // Step 10: Return response
    //             if (!empty($uploadedFiles) && isset($uploadedFiles[0]['url'])) {
    //                 return response()->json([
    //                     'status' => '✅ PDF generated and uploaded to S3 successfully.',
    //                     'url' => $uploadedFiles[0]['url'],
    //                 ]);
    //             } else {
    //                 return response()->json([
    //                     'status' => '❌ Upload failed.',
    //                     'message' => 'Unable to upload PDF to S3.',
    //                 ], 500);
    //             }
    //         }

              
    //         // Fetch required employee and attendance data
          


    public function collectPdfGenerate($stateId, $branchId, $fromDate, $toDate)
{
    try {
        // Step 1: Fetch attendance data
        $dataFetched = $this->AllPdfGenrationForms->fetchAttendanceData('attendance', $branchId, $fromDate, $toDate);

        $detailsData = $dataFetched['attendanceData'];
        $dailyPCounts = $dataFetched['dailyPCounts'];
        $totalPayableDays = $dataFetched['totalPayableDays'];
        $salaryData = $dataFetched['salaryData'];
        $totalOtHours = $dataFetched['totalOtHours'];
        $totalLeaveCount = $dataFetched['totalLeaveCount'];
        $calculateTotalOvertime = $dataFetched['calculateTotalOvertime'];

        $employeeIds = $detailsData->pluck('emp_comapny_job_id')->toArray();
        $month = date('m', strtotime($fromDate));
        $year = date('Y', strtotime($fromDate));

        $dates = collect(CarbonPeriod::create($fromDate, $toDate))->map(fn($date) => $date->format('Y-m-d'))->toArray();

        $dailyAttendance = DB::table('daily_attendance_register')
            ->whereIn('employee_id', $employeeIds)
            ->whereBetween('attendance_date', [$fromDate, $toDate])
            ->orderBy('employee_id')
            ->orderBy('attendance_date')
            ->get()
            ->groupBy('employee_id');

        $maleCount = $detailsData->where('gender', 'male')->count();
        $femaleCount = $detailsData->where('gender', 'female')->count();

        $data = [
            'details' => $detailsData,
            'malecount' => $maleCount,
            'femalecount' => $femaleCount,
            'dates' => $dates,
            'dailyAttendance' => $dailyAttendance,
            'dailyPCounts' => $dailyPCounts,
            'totalPayableDays' => $totalPayableDays,
            'salaryData' => $salaryData,
            'totalOtHours' => $totalOtHours,
            'totalLeaveCount' => $totalLeaveCount,
            'calculateTotalOvertime' => $calculateTotalOvertime,
        ];

        $form = $this->getFirstActiveAttendanceForm($stateId);
        if (!$form) {
            return false;
        }

        $pdfViewName = "{$form->directory_name}.{$form->html_form_name}";
        $pdfContent = PDF::loadView($pdfViewName, $data)
            ->setPaper('a1', 'landscape')
            ->output();

        $filename = "monthly_attendance_{$branchId}_{$year}_{$month}.pdf";
        $folderPath = "state_{$stateId}/entity_{$branchId}/attendance_register/";

        $uploadedFiles = $this->S3FileUploadController->uploadRawFile([
            [
                'content' => $pdfContent,
                'foldername' => $folderPath,
                'fileName' => $filename,
                'document_type' => 'monthly_attendance',
            ]
        ], 'Attdenceform', $branchId);

        if (empty($uploadedFiles[0]['url'])) {
            return false;
        }

        $pdfUrl = $uploadedFiles[0]['url'];
        $pdfPath = ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/');
        $formType = 'monthly_attendance';

        $existingPdf = DB::table('pdf_registrations')
            ->where('branch_id', $branchId)
            ->where('formtype', $formType)
            ->whereDate('formdate', $fromDate)
            ->whereDate('todate', $toDate)
            ->first();

        $registrationData = [
            'branch_id' => $branchId,
            'formtype' => $formType,
            'registered_url' => $pdfPath,
            'state_id' => $stateId,
            'formdate' => $fromDate,
            'todate' => $toDate,
            'is_active' => 1,
            'updated_at' => now(),
        ];

        if ($existingPdf) {
            DB::table('pdf_registrations')
                ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
                ->update($registrationData);
        } else {
            $registrationData['created_at'] = now();
            DB::table('pdf_registrations')->insert($registrationData);
        }

        return true;

    } catch (\Throwable $e) {
        \Log::error('PDF generation failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
        return false;
    }
}




}
