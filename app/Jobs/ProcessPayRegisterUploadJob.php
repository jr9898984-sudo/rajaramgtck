<?php

namespace App\Jobs;

use App\Models\PayRegister;
use App\Models\SubPayReg;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Http\Controllers\AttendanceController;

class ProcessPayRegisterUploadJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $formattedData;
    protected $comparisonResults;
    protected $matchedResults;
    protected $branchId;
    protected $email;

    public function __construct(array $payload)
    {
        $this->formattedData     = $payload['formattedData'];
        $this->comparisonResults = $payload['comparisonResults'];
        $this->matchedResults    = $payload['matchedResults'];
        $this->branchId          = $payload['branchId'];
        $this->email             = $payload['email'];
    }

    public function handle(): void
    {
        $pdfController = app(AttendanceController::class);

        // Check if pay register upload is allowed
        $payCheck = $pdfController->isPayregUploadAllowed($this->formattedData, $this->matchedResults);

        if (!empty($payCheck['error'])) {
            Log::error('PayReg upload blocked: ' . $payCheck['error']);
            return;
        }

        // Check for formula fields
        $pdfController->abortIfFormulaFound($payCheck['data']);

        // Filter valid employees
        $validEmployees = collect($payCheck['data'])->filter(
            fn($emp) => in_array($emp['checkedstatus'], [1, 2])
        );

        if ($validEmployees->isEmpty()) {
            Log::warning('No valid employee data found after checks.');
            return;
        }

        $branchEntityId = $validEmployees->first()['branch_entity_id'] ?? null;
        $startingDate   = $this->formattedData['start_date'] ?? null;
        $endingDate     = $this->formattedData['end_date'] ?? null;
        $timestamp      = now();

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
            } else {
                $payRegister = PayRegister::updateOrCreate(
                    ['employee_id' => $employeeId, 'monthly_start_date' => $startingDate],
                    $payRegData
                );
            }

            if (!$payRegister) {
                Log::error("PayRegister insert/update failed for employee ID: $employeeId");
                continue;
            }

            $subPayRegData['employee_id']      = $employeeId;
            $subPayRegData['pay_reg_id']       = $payRegister->pay_reg_id;
            $subPayRegData['branch_entity_id'] = $branchEntityId;
            $subPayRegData['created_at']       = $timestamp;
            $subPayRegData['updated_at']       = $timestamp;

            if ($checkedStatus == 2) {
                $insertSubPayRegRecords[] = $subPayRegData;
            } else {
                SubPayReg::updateOrInsert(
                    ['employee_id' => $employeeId, 'pay_reg_id' => $payRegister->pay_reg_id],
                    $subPayRegData
                );
            }
        }

        if (!empty($insertSubPayRegRecords)) {
            SubPayReg::insert($insertSubPayRegRecords);
        }
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('ProcessPayRegisterUploadJob failed: ' . $exception->getMessage());
        // Optionally notify admin or send failure email
    }
}
