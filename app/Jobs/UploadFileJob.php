<?php

namespace App\Jobs;

use App\Mail\UploadFailedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;
use Illuminate\Queue\MaxAttemptsExceededException;
use Throwable;

class UploadFileJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $filePath;
    protected $formData;
    protected $userId;
    protected $controllerClass;
    protected $controllerMethod;

    public $tries = 3;       // Max number of retry attempts
    public $timeout = 120;   // Timeout in seconds

    /**
     * Create a new job instance.
     */
    public function __construct($filePath, $formData, $userId, $controllerClass, $controllerMethod)
    {
        $this->filePath = $filePath;
        $this->formData = $formData;
        $this->userId = $userId;
        $this->controllerClass = $controllerClass;
        $this->controllerMethod = $controllerMethod;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        Log::info('UploadFileJob started', [
            'filePath' => $this->filePath,
            'formData' => $this->formData,
            'userId' => $this->userId,
            'controllerClass' => $this->controllerClass,
            'controllerMethod' => $this->controllerMethod,
        ]);

        $controllerInstance = app($this->controllerClass);

        if (!method_exists($controllerInstance, $this->controllerMethod)) {
            Log::error("Method {$this->controllerMethod} does not exist in {$this->controllerClass}");
            return;
        }

        try {
            call_user_func_array([$controllerInstance, $this->controllerMethod], [
                $this->filePath,
                $this->formData,
                $this->userId,
            ]);

            $errors = session('error');
            if (!empty($errors)) {
                Log::warning('UploadFileJob completed with session error: ' . $errors);
                $this->sendFailureNotification($errors);
            } else {
                Log::info('UploadFileJob completed successfully.');
            }

            // ✅ Unset session error after use
            session()->forget('error');

        } catch (Throwable $e) {
            // Let Laravel handle retry/fail
            throw $e;
        }
    }

    /**
     * Handle job failure (e.g., after max retries).
     *
     * @param Throwable $exception
     */
    public function failed(Throwable $exception)
    {
        $errorMessage = $exception instanceof MaxAttemptsExceededException
            ? 'The upload process failed due to too many attempts.'
            : $exception->getMessage();

        Log::error('UploadFileJob crashed', [
            'message' => $errorMessage,
            'trace' => $exception->getTraceAsString(),
        ]);

        $this->sendFailureNotification($errorMessage);
    }

    /**
     * Send the upload failure notification email.
     *
     * @param string|array $errorDetails
     */
    protected function sendFailureNotification($errorDetails)
    {
        $companyId = $this->formData['companySelect'] ?? null;
        $entityId = $this->formData['entitySelect'] ?? null;
        $branchId = $this->formData['branchSelect'] ?? null;

        $controllerParts = explode('\\', $this->controllerClass);
        $fullControllerName = end($controllerParts);
        $reportType = str_replace('Controller', '', $fullControllerName);

        (new UploadFailedNotification)->uploadFailedReport(
            $this->userId,
            $errorDetails,
            $reportType,
            $companyId,
            $entityId,
            $branchId
        );
    }
}
