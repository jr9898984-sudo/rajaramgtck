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

use App\Models\MonthlyAttendanceRecord;



class AttendanceController extends Controller
{

    public function processUpload(Request $request)
    {
        // Step 1: Validate uploaded file
        $this->validateUploadRequest($request);

        // Step 2: Extract and format data
        $formattedData = $this->handleFileProcessing($request);

        if (!empty($formattedData['error'])) {
            return back()->with('error', $formattedData['error']);
        }

        if (empty($formattedData['data'])) {
            return back()->with('error', 'Uploaded file is empty or invalid.');
        }

        // Step 3: Get employees for selected branch
        $employees = $this->getEmployeesByBranch($request);

        // Step 4: Match uploaded data to employees
        $comparisonResults = $this->compareEmployees($formattedData['data'], $employees);
        $matchedResults = array_filter($comparisonResults, fn($r) => $r['status'] === 'EmployeeFound');

        logger([
            'formatted_data_count' => count($formattedData['data']),
            'matched_employees_count' => count($matchedResults),
        ]);

        // Step 5: Check for existing attendance
        $attendanceCheck = $this->isAttendanceUploadAllowed($formattedData, $matchedResults);

        // Include both new and existing records
        $validEmployees = collect($attendanceCheck['data'])->filter(fn($emp) =>
            isset($emp['checkedstatus']) && in_array($emp['checkedstatus'], [1, 2])
        );

        logger('Valid Employees Found: ' . $validEmployees->count());

        if ($validEmployees->isEmpty()) {
            return back()->with('error', 'No valid attendance records to insert or update.');
        }

        // Step 6: Normalize start/end dates
        $startingDate = Carbon::parse($formattedData['start_date'])->format('Y-m-d');
        $endingDate   = Carbon::parse($formattedData['end_date'])->format('Y-m-d');

        // Monthly column list
        $monthlyColumns = [
            'eages_fixed_including_vda', 'absent', 'present', 'leaves', 'holiday',
            'no_of_payable_days', 'total_ot_hours_worked', 'carry_forward_leave', 'remarks',
            'ot_from_time', 'ot_to_time', 'date_of_application', 'date_of_application_status',
            'leave_due_at_beginning_of_year', 'is_active'
        ];

        $insertCount = 0;
        $updateCount = 0;

        // Step 7: Insert or update Monthly Attendance
        foreach ($validEmployees as $result) {
            $employeeId     = $result['emp_company_job_id'] ?? null;
            $branchEntityId = $request->branchSelect ?? null;

            if (!$employeeId || !$startingDate || !$endingDate || !$branchEntityId) {
                logger("Skipped: Missing required fields - EmpID: $employeeId");
                continue;
            }

            // Normalize keys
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
                // Update existing
                DB::table('monthly_attendance_records')
                    ->where('employee_id', $employeeId)
                    ->where('branch_entity_id', $branchEntityId)
                    ->where('monthly_start_date', $startingDate)
                    ->where('monthly_end_date', $endingDate)
                    ->update($record);
                $updateCount++;
            } elseif ($result['checkedstatus'] == 2) {
                // Insert new
                $record['created_at'] = now();
                DB::table('monthly_attendance_records')->insert($record);
                $insertCount++;
            }
        }



            // Step 8: Insert or update Daily Attendance using emp_company_job_id
            foreach ($validEmployees as $employee) {
                // Get emp_company_job_id as employee ID
                $employeeId = isset($employee['emp_company_job_id']) ? (int) $employee['emp_company_job_id'] : null;

                if (!$employeeId) {
                    logger("Skipped daily attendance: Missing employee job ID");
                    continue;
                }

                foreach ($employee as $key => $value) {
                    // Check if key is a valid date (like 01-06-2025)
                    if (!preg_match('/^\d{2}-\d{2}-\d{4}$/', $key)) continue;

                    // Convert to Y-m-d format
                    $date = Carbon::createFromFormat('d-m-Y', $key)->format('Y-m-d');

                    // Ensure the date is within the range
                    if ($date < $startingDate || $date > $endingDate) continue;

                    // Check if record exists
                    $existing = DailyAttendanceRegister::where('employee_id', $employeeId)
                                ->where('attendance_date', $date)
                                ->first();

                    if ($existing) {
                        // Update
                        $existing->update([
                            'attendance_status' => $value,
                            'updated_at'        => now(),
                        ]);
                    } else {
                        // Insert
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


    // Step 9: Handle unmatched/duplicate employees for export
    $filteredResults = array_filter($comparisonResults, fn($r) =>
        in_array($r['status'], ['DuplicateEmployeeFound', 'EmployeeNotFound', 'MissingEmployee'])
    );

    if (!empty($filteredResults)) {
        $exportData = [['S.No', 'EMPLOYEE_ID', 'Status']];
        foreach ($filteredResults as $index => $r) {
            $exportData[] = [$index + 1, $r['EMPLOYEE_ID'] ?? 'N/A', $r['status']];
        }

        session()->put('exportData', $exportData);

        return back()->with([
            'success' => "$insertCount records inserted, $updateCount records updated.",
            'danger'  => 'Some employees were unmatched or duplicate. Please review the export file.',
        ]);
    }

    return back()->with('success', "$insertCount records inserted, $updateCount records updated successfully.");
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
        $file = $request->file('file');
        $uploadsheet = Excel::toArray([], $file)[0] ?? [];
    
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
                    $rowData['EAGES_fIXED_INCLUDING_VDA'], 
                    $rowData['ABSENT'], 
                    $rowData['LEAVES'], 
                    $rowData['PRESENT'], 
                    $rowData['HD'], 
                    $rowData['NO_OF_PAYABLE_DAYS']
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


}
