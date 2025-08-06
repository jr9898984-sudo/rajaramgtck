<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\PayRegReportController; // or any common controller

class ProcessFileUploadJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected string $filePath;
    protected array $formData;
    protected ?int $userId;

    public function __construct(string $filePath, array $formData, ?int $userId)
    {
        $this->filePath = $filePath;
        $this->formData = $formData;
        $this->userId = $userId;
    }


    

    public function handle()
    {
        try {
            $controller = app(PayRegReportController::class); // change if using general handler
            $controller->processUploadFromJob($this->filePath, $this->formData, $this->userId);
        } catch (\Exception $e) {
            Log::error("Upload Job Failed: " . $e->getMessage());
        }
    }
}
