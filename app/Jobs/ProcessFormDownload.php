<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessFormDownload implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $requestData;
    public $formMethodMap;

    public function __construct(array $requestData, array $formMethodMap)
    {
        $this->requestData = $requestData;
        $this->formMethodMap = $formMethodMap;
    }

    public function handle()
    {
        $request = new \Illuminate\Http\Request();
        $request->merge($this->requestData);

        $controllers = [
            \App\Http\Controllers\AllPdfGenrationForms::class,
            \App\Http\Controllers\EaseCompliancePdfController::class,
            \App\Http\Controllers\AccidentController::class,
            \App\Http\Controllers\WorkmenForm1Controller::class,
            \App\Http\Controllers\LeaveRegisterController::class,
            \App\Http\Controllers\NilRegisterController::class,
            \App\Http\Controllers\HaryanaController::class,
            \App\Http\Controllers\DeductionRegisterController::class,
        ];

        $allResponses = [];

        // Loop over the form-method map passed from controller
        foreach ($this->formMethodMap as $formPrefix => $methodName) {
            $methodFound = false;

            foreach ($controllers as $controllerClass) {
                $controller = app($controllerClass);
                if (method_exists($controller, $methodName)) {
                    $allResponses[$formPrefix] = $controller->$methodName($request);
                    $methodFound = true;
                    break;
                }
            }

            if (!$methodFound) {
                Log::warning("Method {$methodName} not found for {$formPrefix}");
            }
        }

        // NIL PDFs
        $nilFunctions = [];
        foreach ($allResponses as $formPrefix => $response) {
            $isNil = is_null($response) || (is_array($response) && empty(array_filter($response)));
            if ($isNil) {
                $nilFunctions[] = $this->formMethodMap[$formPrefix];
            }
        }

        if (!empty($nilFunctions)) {
            app(\App\Http\Controllers\NilRegisterController::class)
                ->AutoGenerateNil(
                    $request->state_id,
                    $request->branch_entity_id,
                    $request->month,
                    $request->year,
                    $nilFunctions
                );
        }

        Log::info("Form download job completed", $allResponses);
    }
}
