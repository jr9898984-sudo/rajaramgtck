<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;
use Illuminate\Queue\MaxAttemptsExceededException;
use App\Http\Controllers\PdfProcessAndMailController;
use Illuminate\Http\Request;

class CommonS3FileUploadJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $branch_entity_id;
    protected $state_id;
    protected $userId;
    protected $controllerClass;
    protected $method;
    protected $request;

    public $tries = 3;
    public $timeout = 300; // You had a timeout of 120. Increase if needed.

    public function __construct($branch_entity_id, $state_id, $userId, $controllerClass, $method, $request)
    {
        $this->branch_entity_id = $branch_entity_id;
        $this->state_id = $state_id;
        $this->userId = $userId;
        $this->controllerClass = $controllerClass;
        $this->method = $method;
        $this->request = $request; // Raw data instead of Request object
    }

    public function handle()
    {
        Log::info('CommonS3FileUploadJob started', [
            'controller' => $this->controllerClass,
            'method' => $this->method,
            'user_id' => $this->userId
        ]);

        $controllerInstance = app($this->controllerClass);

        if (!method_exists($controllerInstance, $this->method)) {
            Log::error("Method {$this->method} does not exist in {$this->controllerClass}");
            return;
        }

        try {
            // Convert raw data to a Request instance

            $response = call_user_func_array(
                [$controllerInstance, $this->method],
                [$request]
            );

            // Assume controller sets this if something went wrong
            $errors = session('error') ?? null;

            if (!empty($errors)) {
                Log::warning('Job completed with session error: ' . $errors);
                $this->sendMail('failed', $errors);
            } else {
                Log::info('Job completed successfully.');
                $this->sendMail('success');
            }

            session()->forget('error');
        } catch (Throwable $e) {
            Log::error("Exception caught in job: " . $e->getMessage());
            $this->sendMail('failed', $e->getMessage());
            throw $e; // Required to trigger `failed()` method
        }
    }

    public function failed(Throwable $exception)
    {
        $errorMessage = $exception instanceof MaxAttemptsExceededException
            ? 'The upload process failed due to too many attempts.'
            : $exception->getMessage();

        Log::error('CommonS3FileUploadJob failed', [
            'message' => $errorMessage,
            'trace' => $exception->getTraceAsString(),
        ]);

        $this->sendMail('failed', $errorMessage);
    }

    protected function sendMail($type, $errorDetails = null)
    {
        $controllerParts = explode('\\', $this->controllerClass);
        $fullControllerName = end($controllerParts);
        $reportType = str_replace('Controller', '', $fullControllerName);

        $notification = new PdfProcessAndMailController();

        if ($type === 'success') {
            $notification->sendSuccessNotificationWithReport(
                $this->userId,
                $reportType,
                $this->state_id,
                $this->branch_entity_id
            );
        } else {
            $notification->sendFailureNotificationWithReport(
                $this->userId,
                $reportType,
                $errorDetails,
                $this->state_id,
                $this->branch_entity_id
            );
        }
    }
}
