<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Jobs\CommonS3FileUploadJob;

class FileUploadSaveDataS3Controller extends Controller
{
    public function savePDFData(Request $request)
    {
        $userId = optional($request->user())->id ?? 0;

        $branch_entity_id = $request->input('branch_entity_id');
        $state_id = $request->input('state_id');

        $controllerShort = Str::studly($request->input('controller'));
        $method = 'Processdfgenerate';

        $allowedControllers = [
            'AllPdfGenrationForms',
        ];

        if (!in_array($controllerShort, $allowedControllers)) {
            return back()->withErrors(['controller' => 'Invalid controller selected.']);
        }

        $controllerClass = "App\\Http\\Controllers\\{$controllerShort}";

        if (!class_exists($controllerClass)) {
            return back()->withErrors(['controller' => 'Controller class not found.']);
        }

        $controllerInstance = app($controllerClass);

        if (!method_exists($controllerInstance, $method)) {
            return back()->withErrors(['method' => "Method '{$method}' not found in {$controllerShort} controller."]);
        }

        CommonS3FileUploadJob::dispatch(
            $request->all(),         // Form data
            $branch_entity_id,
            $state_id,
            $userId,
            $controllerInstance,
            $method
        );

        return back()->with('success', "PDF generation request submitted.");
    }
}
