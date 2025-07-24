<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Log;

class UploadFileJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $filePath;
    protected $formData;
    protected $userId;
    protected $controllerClass;
    protected $controllerMethod;

    public function __construct($filePath, $formData, $userId, $controllerClass, $controllerMethod)
    {
        $this->filePath = $filePath;
        $this->formData = $formData;
        $this->userId = $userId;
        $this->controllerClass = $controllerClass;
        $this->controllerMethod = $controllerMethod;
    }

    public function handle()
    {
        Log::info('UploadFileJob started', [
            'filePath' => $this->filePath,
            'formData' => $this->formData,
            'userId' => $this->userId,
            'controllerClass' => $this->controllerClass,
            'controllerMethod' => $this->controllerMethod,
        ]);

        // Resolve controller from service container
        $controllerInstance = app($this->controllerClass);

        if (!method_exists($controllerInstance, $this->controllerMethod)) {
            Log::error("Method {$this->controllerMethod} does not exist in {$this->controllerClass}");
            return;
        }

        // Call the method with parameters
        call_user_func_array([$controllerInstance, $this->controllerMethod], [
            $this->filePath,
            $this->formData,
            $this->userId,
        ]);

        Log::info('UploadFileJob completed.');
    }
}
