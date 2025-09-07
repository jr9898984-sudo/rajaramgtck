<?php

namespace App\Jobs;

use App\Models\UnpaidAccumulation;
use App\Models\ContentRegister;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Maatwebsite\Excel\Facades\Excel;

class ProcessUnpaidAccumulationUpload implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $filePath, $companyId, $entityId, $branchId, $startDate, $endDate, $email;

    public function __construct($filePath, $companyId, $entityId, $branchId, $startDate, $endDate, $email = null)
    {
        $this->filePath = $filePath;
        $this->companyId = $companyId;
        $this->entityId = $entityId;
        $this->branchId = $branchId;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->email = $email;
    }

    public function handle()
    {
        $data = Excel::toArray([], $this->filePath);
        $sheet = $data[0] ?? [];

        if (count($sheet) < 2) return;

        $uploadedHeaders = array_values(array_filter(array_map('trim', $sheet[0]), fn($v) => $v !== null && $v !== ''));

        $contentRegister = ContentRegister::where('page_name', 'unpaid-accumulations')->where('is_active', 1)->first();
        $expectedHeaders = array_keys(json_decode($contentRegister->header_details ?? '{}', true));
        $mismatchedColumns = array_diff($uploadedHeaders, $expectedHeaders);
        if (!empty($mismatchedColumns)) return;

        $branchPrefixColumnIndex = array_search('BRANCH_CODE', $uploadedHeaders);
        $branchPrefixExcel = trim($sheet[1][$branchPrefixColumnIndex] ?? '');
        $validBranchPrefixes = DB::table('company_branch')->where('branch_entity_id', $this->branchId)->pluck('branch_prefix')->toArray();
        if (!in_array($branchPrefixExcel, $validBranchPrefixes)) return;

        // Fetch employees
        $employees = $this->getEmployees($this->branchId, $branchPrefixExcel);
        $sheetData = array_map(fn($r) => array_map('trim', $r), array_slice($sheet, 1));

        $formattedData = array_map(function ($row) use ($uploadedHeaders) {
            $row = array_slice($row, 0, count($uploadedHeaders));
            $assoc = array_combine($uploadedHeaders, $row);
            if (isset($assoc['UNPAID_ACCUMULATION_DUE_DATE']) && is_numeric($assoc['UNPAID_ACCUMULATION_DUE_DATE'])) {
                $baseDate = \DateTime::createFromFormat('Y-m-d', '1899-12-30');
                $assoc['UNPAID_ACCUMULATION_DUE_DATE'] = $baseDate->modify("+" . ((int)$assoc['UNPAID_ACCUMULATION_DUE_DATE']) . " days")->format('Y-m-d');
            }
            return $assoc;
        }, $sheetData);

        $comparisonResults = [];
        foreach ($formattedData as $row) {
            $employeeId = $row['EMPLOYEE_ID'] ?? null;
            $status = 'EmployeeNotFound';

            if ($employeeId && $employees->has($employeeId)) {
                $row['employee_personal_id'] = $employees[$employeeId]->employee_personal_id ?? null;
                $status = 'EmployeeFound';
            } elseif (!$employeeId) {
                $status = 'InvalidEmployeeID';
            }

            $comparisonResults[] = array_merge($row, ['status' => $status]);
        }

        $matchedResults = array_filter($comparisonResults, fn($r) => $r['status'] === 'EmployeeFound');
        $branchEntityId = $employees->first()->company_branch_id ?? null;

        foreach ($matchedResults as $r) {
            $empDetailsData = array_diff_key($r, ['status' => '']);
            $record = UnpaidAccumulation::firstOrNew([
                'employee_id' => $r['employee_personal_id'] ?? null,
                'unpaid_monthly_start_date' => $this->startDate,
                'unpaid_monthly_end_date' => $this->endDate,
                'branch_entity_id' => $branchEntityId,
            ]);

            $existing = $record->unpaid_emp_details ? json_decode($record->unpaid_emp_details, true) : [];
            $record->unpaid_emp_details = json_encode(array_merge($existing, $empDetailsData));
            $record->save();
        }

        // Log or email report if needed
        if (!empty($this->email)) {
            // Optional: Send success or error email
        }
    }

    protected function getEmployees($branchId, $prefix)
    {
        return DB::table('employees')
            ->where('branch_id', $branchId)
            ->where('branch_prefix', $prefix)
            ->get()
            ->keyBy('employee_id');
    }
}
