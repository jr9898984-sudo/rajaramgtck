<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use ZipArchive;

use App\Mail\StateFormsZipMail;
use App\Models\BranchEntity;
use App\Models\State;

class ProcessStateFormsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $companyId, $entityId, $branchId, $stateId, $userId;
    protected string $month, $year;
    protected array $functionNames;

    public function __construct(
        int $companyId,
        int $entityId,
        int $branchId,
        string $month,
        string $year,
        int $stateId,
        int $userId,
        array $functionNames
    ) {
        $this->companyId = $companyId;
        $this->entityId = $entityId;
        $this->branchId = $branchId;
        $this->month = $month;
        $this->year = $year;
        $this->stateId = $stateId;
        $this->userId = $userId;
        $this->functionNames = $functionNames;
    }

    public function handle(): void
    {
        $controller = app(\App\Http\Controllers\MonthwiseBulkDownloadController::class);

        foreach ($this->functionNames as $functionName) {
            try {
                if (!method_exists($controller, $functionName)) {
                    Log::warning("Method {$functionName} not found in controller.");
                    continue;
                }

                $result = $controller->{$functionName}(
                    $this->companyId,
                    $this->entityId,
                    $this->branchId,
                    $this->month,
                    $this->year,
                    $this->stateId,
                    $this->userId
                );

                if (isset($result['error'])) {
                    Log::warning("{$functionName} error: " . $result['error']);
                    continue;
                }

                $paths = is_array($result['path']) ? $result['path'] : [$result['path']];

                foreach ($paths as $path) {
                    DB::table('state_form_pdfs')->updateOrInsert(
                        [
                            'user_id'    => $this->userId,
                            'company_id' => $this->companyId,
                            'entity_id'  => $this->entityId,
                            'branch_id'  => $this->branchId,
                            'state_id'   => $this->stateId,
                            'form_name'  => $result['form_name'],
                            'month'      => $this->month,
                            'year'       => $this->year,
                            'pdf_path'   => $path,
                        ],
                        [
                            'updated_at' => Carbon::now(),
                            'created_at' => Carbon::now(),
                        ]
                    );

                    Log::info("PDF saved: {$result['form_name']} at {$path}");
                }

            } catch (\Exception $e) {
                Log::error("Exception in {$functionName}: " . $e->getMessage());
            }
        }

        // Create ZIP from all saved PDF paths
        $pdfPaths = DB::table('state_form_pdfs')
            ->where([
                ['user_id', '=', $this->userId],
                ['company_id', '=', $this->companyId],
                ['entity_id', '=', $this->entityId],
                ['branch_id', '=', $this->branchId],
                ['state_id', '=', $this->stateId],
                ['month', '=', $this->month],
                ['year', '=', $this->year],
            ])
            ->pluck('pdf_path')
            ->toArray();

        $zipFileName = "StateForms_{$this->userId}_{$this->month}_{$this->year}.zip";
        $zipFilePath = storage_path("app/public/{$zipFileName}");

        $zip = new ZipArchive;
        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            foreach ($pdfPaths as $path) {
                $fullPath = Storage::disk('public')->path($path);
                if (file_exists($fullPath)) {
                    $zip->addFile($fullPath, basename($path));
                }
            }
            $zip->close();
        }

        // Send ZIP file via email
        $userEmail = DB::table('users')->where('id', $this->userId)->value('email');

        $branch = BranchEntity::where('branch_entity_id', $this->branchId)
            ->where('is_active', 1)
            ->first();

        $state = State::where('id', $this->stateId)
            ->where('is_active', 1)
            ->first(); 

        $branchName = $branch?->branch_name ?? 'Branch';
        $stateName  = $state?->state_name ?? 'State';

        if ($userEmail && file_exists($zipFilePath)) {
            Mail::to($userEmail)->send(new StateFormsZipMail(
                $zipFileName,
                $branchName,
                $stateName,
                $this->month,
                $this->year
            ));
            Log::info("ZIP email sent to {$userEmail}");
        } else {
            Log::warning("Email or ZIP missing for user ID {$this->userId}");
        }
    }
}
