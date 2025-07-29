<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use App\Http\Controllers\PayRegReportController;
use App\Models\User;

class ProcessPayRegisterUploadJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $filePath;
    protected $formData;
    protected $userId;

    /**
     * Create a new job instance.
     *
     * @param string $filePath
     * @param array $formData
     * @param int|null $userId
     */
    public function __construct($filePath, array $formData, $userId = null)
    {
        $this->filePath = $filePath;
        $this->formData = $formData;
        $this->userId = $userId;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        try {
            // Full path to the stored file
            $fullPath = storage_path("app/{$this->filePath}");

            // Ensure the file exists
            if (!file_exists($fullPath)) {
                Log::error("PayReg Job: File not found at path: {$fullPath}");
                return;
            }

            // Create UploadedFile instance from stored path
            $uploadedFile = new UploadedFile(
                $fullPath,
                basename($fullPath),
                null,
                null,
                true // mark as test file
            );

            // Create a fake Request instance
            $request = new Request();
            $request->merge($this->formData);
            $request->files->set('file', $uploadedFile);

            // Set authenticated user resolver
            if ($this->userId) {
                $request->setUserResolver(function () {
                    return User::find($this->userId);
                });
            }

            // Call the controller method to process the request
            $controller = app(PayRegReportController::class);
            $controller->processUploadFromJob($request);
        } catch (\Exception $e) {
            Log::error('Error processing PayRegister upload job: ' . $e->getMessage());
        }
    }
}
