<?php

namespace App\Jobs;

use App\Exports\UnmatchedEmployeesExport;
use App\Models\DailyAttendanceRegister;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Maatwebsite\Excel\Facades\Excel;
use ZipArchive;

class ProcessAttendanceData implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $validEmployees;
    protected $startingDate;
    protected $endingDate;
    protected $branchId;
    protected $comparisonResults;
    protected $userEmail;

    public function __construct($validEmployees, $startingDate, $endingDate, $branchId, $comparisonResults, $userEmail)
    {
        $this->validEmployees = $validEmployees;
        $this->startingDate = $startingDate;
        $this->endingDate = $endingDate;
        $this->branchId = $branchId;
        $this->comparisonResults = $comparisonResults;
        $this->userEmail = $userEmail;
    }

    public function handle()
    {
        $startingDate = Carbon::parse($this->startingDate)->format('Y-m-d');
        $endingDate = Carbon::parse($this->endingDate)->format('Y-m-d');
        $branchId = $this->branchId;
        $validEmployees = collect($this->validEmployees);

        $monthlyColumns = [
            'eages_fixed_including_vda', 'absent', 'present', 'leaves', 'holiday',
            'no_of_payable_days', 'total_ot_hours_worked', 'carry_forward_leave', 'remarks',
            'ot_from_time', 'ot_to_time', 'date_of_application', 'date_of_application_status',
            'leave_due_at_beginning_of_year', 'is_active'
        ];

        $insertCount = 0;
        $updateCount = 0;

        // Step 1: Process Monthly Attendance
        foreach ($validEmployees as $result) {
            $employeeId = $result['employee_personal_id'] ?? null;
            if (!$employeeId) {
                logger("Skipped: Missing employee ID");
                continue;
            }

            $normalized = collect($result)->mapWithKeys(fn($v, $k) => [strtolower($k) => $v])->toArray();
            $record = [
                'employee_id' => $employeeId,
                'branch_entity_id' => $branchId,
                'monthly_start_date' => $startingDate,
                'monthly_end_date' => $endingDate,
                'updated_at' => now(),
            ];

            foreach ($monthlyColumns as $column) {
                if (isset($normalized[$column])) {
                    $record[$column] = $normalized[$column];
                }
            }

            if ($result['checkedstatus'] == 1) {
                DB::table('monthly_attendance_records')
                    ->where('employee_id', $employeeId)
                    ->where('branch_entity_id', $branchId)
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

        // Step 2: Process Daily Attendance
        foreach ($validEmployees as $employee) {
            $employeeId = $employee['employee_personal_id'] ?? null;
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
                        'updated_at' => now(),
                    ]);
                } else {
                    DailyAttendanceRegister::create([
                        'employee_id' => $employeeId,
                        'attendance_date' => $date,
                        'attendance_status' => $value,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        // Step 3: Generate PDF using controller method
        $stateId = DB::table('company_branch')
            ->where('branch_entity_id', $branchId)
            ->value('branch_state_id');

        $response = app()->call('App\Http\Controllers\AttendanceController@collectPdfGenerate', [
            'stateId' => $stateId,
            'branchId' => $branchId,
            'fromdate' => $startingDate,
            'todate' => $endingDate,
        ]);

        $pdfUrl = $response->getData()->url ?? null;
        $pdfPath = $pdfUrl ? ltrim(parse_url($pdfUrl, PHP_URL_PATH), '/') : null;

        // Step 4: Save PDF registration
        $formType = 'monthly_attendance';
        $registrationData = [
            'branch_id' => $branchId,
            'formtype' => $formType,
            'registered_url' => $pdfPath,
            'state_id' => $stateId,
            'formdate' => $startingDate,
            'todate' => $endingDate,
            'is_active' => 1,
            'updated_at' => now(),
        ];

        $existingPdf = DB::table('pdf_registrations')
            ->where('branch_id', $branchId)
            ->where('formtype', $formType)
            ->whereDate('formdate', $startingDate)
            ->whereDate('todate', $endingDate)
            ->first();

        if ($existingPdf) {
            DB::table('pdf_registrations')
                ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
                ->update($registrationData);
        } else {
            $registrationData['created_at'] = now();
            DB::table('pdf_registrations')->insert($registrationData);
        }

        // Step 5: Export Unmatched/Duplicates
        $filteredResults = array_filter($this->comparisonResults, fn($r) =>
            in_array($r['status'], ['DuplicateEmployeeFound', 'EmployeeNotFound', 'MissingEmployee'])
        );

        if (!empty($filteredResults)) {
            $exportData = [['S.No', 'EMPLOYEE_ID', 'Status']];
            foreach ($filteredResults as $index => $r) {
                $exportData[] = [$index + 1, $r['EMPLOYEE_ID'] ?? 'N/A', $r['status']];
            }

            $fileName = 'unmatched_employees_' . now()->format('Ymd_His') . '.xlsx';
            Excel::store(new UnmatchedEmployeesExport($exportData), $fileName, 'local');

            $zipFileName = str_replace('.xlsx', '.zip', $fileName);
            $zipPath = storage_path("app/$zipFileName");

            $zip = new ZipArchive;
            if ($zip->open($zipPath, ZipArchive::CREATE) === true) {
                $zip->addFile(storage_path("app/$fileName"), $fileName);
                $zip->close();
            }

            if (!empty($this->userEmail)) {
                Mail::raw('Please find attached the unmatched employee report.', function ($message) use ($zipPath) {
                    $message->to($this->userEmail)
                        ->subject('Unmatched Employee Report')
                        ->attach($zipPath);
                });
            }
        }

        // Step 6: Final success email
        if (!empty($this->userEmail)) {
            Mail::raw("Attendance upload completed.\nInserted: $insertCount\nUpdated: $updateCount.", function ($message) {
                $message->to($this->userEmail)->subject('Attendance Upload Complete');
            });
        }
    }
}
