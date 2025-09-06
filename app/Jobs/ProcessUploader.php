<?php

namespace App\Jobs;

use App\Models\DailyAttendanceRegister;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class ProcessUploader implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $tempFileName;
    protected $branchId;
    protected $email;

    public function __construct($tempFileName, $branchId, $email)
    {
        $this->tempFileName = $tempFileName;
        $this->branchId = $branchId;
        $this->email = $email;
    }

    public function handle()
    {
        try {
            $raw = Storage::disk('local')->get("attendance_temp/{$this->tempFileName}");
            $data = json_decode($raw, true);

            $formattedData = $data['formattedData'];
            $comparisonResults = $data['comparisonResults'];
            $validEmployees = collect($data['validEmployees']);
            $branchId = $this->branchId;

            $startDate = Carbon::parse($formattedData['start_date'])->format('Y-m-d');
            $endDate = Carbon::parse($formattedData['end_date'])->format('Y-m-d');

            $monthlyColumns = [
                'eages_fixed_including_vda', 'absent', 'present', 'leaves', 'holiday',
                'no_of_payable_days', 'total_ot_hours_worked', 'carry_forward_leave', 'remarks',
                'ot_from_time', 'ot_to_time', 'date_of_application', 'date_of_application_status',
                'leave_due_at_beginning_of_year', 'is_active',
            ];

            foreach ($validEmployees as $employee) {
                $employeeId = $employee['employee_personal_id'] ?? null;
                if (!$employeeId) continue;

                $normalized = collect($employee)->mapWithKeys(fn($v, $k) => [strtolower($k) => $v])->toArray();

                $record = [
                    'employee_id' => $employeeId,
                    'branch_entity_id' => $branchId,
                    'monthly_start_date' => $startDate,
                    'monthly_end_date' => $endDate,
                    'updated_at' => now(),
                ];

                foreach ($monthlyColumns as $column) {
                    if (isset($normalized[$column])) {
                        $record[$column] = $normalized[$column];
                    }
                }

                if ($employee['checkedstatus'] == 1) {
                    DB::table('monthly_attendance_records')
                        ->where('employee_id', $employeeId)
                        ->where('branch_entity_id', $branchId)
                        ->where('monthly_start_date', $startDate)
                        ->where('monthly_end_date', $endDate)
                        ->update($record);
                } elseif ($employee['checkedstatus'] == 2) {
                    $record['created_at'] = now();
                    DB::table('monthly_attendance_records')->insert($record);
                }
            }

            foreach ($validEmployees as $employee) {
                $employeeId = $employee['employee_personal_id'] ?? null;
                if (!$employeeId) continue;

                foreach ($employee as $key => $value) {
                    if (!preg_match('/^\d{2}-\d{2}-\d{4}$/', $key)) continue;

                    $date = Carbon::createFromFormat('d-m-Y', $key)->format('Y-m-d');
                    if ($date < $startDate || $date > $endDate) continue;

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

            // Optional: clean up the file
            // Storage::disk('local')->delete("attendance_temp/{$this->tempFileName}");

        } catch (\Throwable $e) {
            Log::error('❌ Attendance Upload Job Failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
        }
    }
}
