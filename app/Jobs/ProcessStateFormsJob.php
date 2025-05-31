<?php

namespace App\Jobs;

use App\Models\StateWiseAllForms;
use App\Models\StateFormPdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Exception;

class ProcessStateFormsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $companyId;
    protected int $entityId;
    protected int $branchId;
    protected string $month;
    protected string $year;
    protected int $stateId;
    protected int $user;

    /**
     * Create a new job instance.
     */
    public function __construct(
        int $companyId,
        int $entityId,
        int $branchId,
        string $month,
        string $year,
        int $stateId,
        int $user
    ) {
        $this->companyId = $companyId;
        $this->entityId = $entityId;
        $this->branchId = $branchId;
        $this->month = $month;
        $this->year = $year;
        $this->stateId = $stateId;
        $this->user = $user;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            $statewiseForms = StateWiseAllForms::where('state_id', $this->stateId)
                ->where('is_active', 1)
                ->select('form_name', 'form_prefix', 'html_form_name', 'directory_name', 'bulkss3pdfsave_functions')
                ->get();

            $formsWithFunctions = $statewiseForms->filter(function ($item) {
                return !empty($item->bulkss3pdfsave_functions);
            });

            $controller = app('App\Http\Controllers\CompanyWiseBulkUploadController');

            foreach ($formsWithFunctions as $form) {
                $function = $form->bulkss3pdfsave_functions;

                if (!method_exists($controller, $function)) {
                    throw new Exception("Method [$function] does not exist in CompanyWiseBulkUploadController.");
                }

                // Call the PDF generation function
                $pdfContent = $controller->$function(
                    $this->companyId,
                    $this->entityId,
                    $this->branchId,
                    $this->month,
                    $this->year,
                    $this->stateId
                );

                if (!$pdfContent) {
                    throw new Exception("No PDF content returned from method [$function].");
                }

                // Save PDF to storage
                $path = "pdfs/{$this->companyId}/{$this->entityId}/{$this->branchId}/{$this->year}/{$this->month}/{$form->form_name}.pdf";
                $saved = Storage::disk('public')->put($path, $pdfContent);

                if (!$saved) {
                    throw new Exception("Failed to save PDF at path: $path");
                }

                // Save record in the database
                StateFormPdf::create([
                    'user_id' => $this->user,
                    'company_id' => $this->companyId,
                    'entity_id' => $this->entityId,
                    'branch_id' => $this->branchId,
                    'state_id' => $this->stateId,
                    'form_name' => $form->form_name,
                    'pdf_path' => $path,
                    'month' => $this->month,
                    'year' => $this->year,
                ]);
            }

            Log::info("✅ ProcessStateFormsJob completed for Company: {$this->companyId}, State: {$this->stateId}, {$this->month}/{$this->year}");

        } catch (Exception $e) {
            Log::error("❌ ProcessStateFormsJob failed: " . $e->getMessage(), [
                'company_id' => $this->companyId,
                'entity_id' => $this->entityId,
                'branch_id' => $this->branchId,
                'state_id' => $this->stateId,
                'month' => $this->month,
                'year' => $this->year,
            ]);

            // Re-throw the exception so Laravel can mark the job as failed
            throw $e;
        }
    }
}
