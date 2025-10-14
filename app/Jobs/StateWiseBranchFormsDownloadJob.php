<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class StateWiseBranchFormsDownloadJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected array $allMethods; // Flat array of method names
    protected array $requestData;
    protected array $userData;

    // Controllers to search for methods
    protected array $controllers = [
        \App\Http\Controllers\AllPdfGenrationForms::class,
        \App\Http\Controllers\EaseCompliancePdfController::class,
        \App\Http\Controllers\AccidentController::class,
        \App\Http\Controllers\WorkmenForm1Controller::class,
        \App\Http\Controllers\LeaveRegisterController::class,
        \App\Http\Controllers\NilRegisterController::class,
    ];

    public function __construct(array $allMethods, array $requestData, array $userData = [])
    {
        $this->allMethods = $allMethods;
        $this->requestData = $requestData;
        $this->userData = $userData;
    }

    public function handle()
    {
        $allFiles = [];

        try {
            $request = new Request($this->requestData);

            if (!empty($this->userData)) {
                $request->setUserResolver(fn() => (object)$this->userData);
            }

            // Loop through all methods
            foreach ($this->allMethods as $method) {

                $found = false;

                // Search which controller contains this method
                foreach ($this->controllers as $controllerClass) {
                    $controller = app($controllerClass);

                    if (method_exists($controller, $method)) {
                        $found = true;

                        $files = call_user_func([$controller, $method], $request);

                        if (!empty($files)) {
                            foreach ($files as $file) {
                                $allFiles[] = $file;
                            }
                        }
                        break; // Stop searching other controllers
                    }
                }

                if (!$found) {
                    Log::warning("Method {$method} not found in any controller");
                }
            }

        } catch (\Throwable $e) {
            Log::error("Error in StateWiseBranchFormsDownloadJob: " . $e->getMessage());
        }

        return $allFiles;
    }
}
