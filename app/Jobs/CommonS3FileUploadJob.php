<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;
use App\Http\Controllers\PdfProcessAndMailController;
use App\Models\User;

class CommonS3FileUploadJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $controllerClass;
    protected $method;
    protected $requestData;
    protected $userData;

    /**
     * Create a new job instance.
     */
    public function __construct($controllerClass, $method, array $requestData, array $userData = [])
    {
        $this->controllerClass = $controllerClass;
        $this->method = $method;
        $this->requestData = $requestData;
        $this->userData = $userData;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        try {
            $request = new Request($this->requestData);

            // Inject user into request context if provided
            if (!empty($this->userData)) {
                $user = new User($this->userData);
                $request->setUserResolver(fn() => $user);
            }

            $controller = app($this->controllerClass);

            if (!method_exists($controller, $this->method)) {
                Log::error("Method '{$this->method}' not found in controller {$this->controllerClass}.");
                return;
            }
            $response = call_user_func_array([$controller, $this->method], [$request]);

            if (!empty($response['status']) && $response['status'] === true) {
                $this->sendMail('success', $response['message'], $request);
            } else {
                Log::error(
                    "CommonS3FileUploadJob Failed: "
                );
                $this->sendMail('failed', $response['message'], $request);
            }

        } catch (Throwable $e) {
            Log::error("CommonS3FileUploadJob Failed: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Send mail notification.
     */
    protected function sendMail($type, $reportType, $request)
    {


        $notification = new PdfProcessAndMailController();

        if ($type === 'success') {
            $notification->sendSuccessNotificationWithReport($reportType, $request);
        } else {
            $notification->sendFailureNotificationWithReport($reportType, $request);
        }
    }
}
