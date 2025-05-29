<?php


namespace App\Jobs;

use App\Models\StateWiseAllForms;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessStateFormsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $companyId, $entityId, $branchId, $month, $year, $stateId;

    public function __construct($companyId, $entityId, $branchId, $month, $year, $stateId)
    {
        $this->companyId = $companyId;
        $this->entityId = $entityId;
        $this->branchId = $branchId;
        $this->month = $month;
        $this->year = $year;
        $this->stateId = $stateId;
    }

  public function handle()
{
    $statewise = StateWiseAllForms::where('state_id', $this->stateId)
        ->where('is_active', 1)
        ->select('form_name', 'state_id', 'form_prefix', 'html_form_name', 'directory_name', 'is_active', 'bulkss3pdfsave_functions')
        ->get();

    $withFunction = $statewise->filter(function ($item) {
        return isset($item->bulkss3pdfsave_functions) && !empty($item->bulkss3pdfsave_functions);
    });

    foreach ($withFunction as $form) {
        $function = $form->bulkss3pdfsave_functions;

        try {
            $controller = app('App\Http\Controllers\CompanyWiseBulkUploadController');

            if (method_exists($controller, $function)) {
                $controller->$function(
                    $this->companyId,
                    $this->entityId,
                    $this->branchId,
                    $this->month,
                    $this->year,
                    $this->stateId
                );
            } else {
                Log::warning("Method [$function] does not exist in CompanyWiseBulkUploadController.");
            }
        } catch (\Exception $e) {
            Log::error("Error running [$function]: " . $e->getMessage(), [
                'company_id' => $this->companyId,
                'entity_id' => $this->entityId,
                'branch_id' => $this->branchId,
                'month' => $this->month,
                'year' => $this->year,
                'state_id' => $this->stateId,
            ]);
        }
    }
}
}
