<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UploadFileController extends Controller
{
    public function upload(Request $request)
    {
        // Step 1: Validate input
        $request->validate([
            'file' => 'nullable|file|mimes:xlsx,xls,csv',
            'companySelect' => 'nullable|string',
            'entitySelect' => 'nullable|string',
            'branchSelect' => 'nullable|string',
            'date_range' => 'nullable|string',
            'controller' => 'nullable|string',
            'method' => 'nullable|string',
        ]);

        // Step 2: Store uploaded file
        $filePath = $request->file('file')->store('common_uploads');

        // Step 3: Form data
        $formData = [
            'companySelect' => $request->input('companySelect'),
            'entitySelect' => $request->input('entitySelect'),
            'branchSelect' => $request->input('branchSelect'),
            'date_range' => $request->input('date_range'),
        ];

        // Step 4: User ID
        $userId = optional($request->user())->id ?? 0;

        // Step 5: Controller & method from form
        $controllerShort = Str::studly($request->input('controller')); // e.g. AttendanceController
        $method = $request->input('method'); // e.g. processUpload

        // Step 6: Whitelist controller names
        $allowedControllers = ['AttendanceController', 'PayRegReportController', 'ChildLabourController','SuspensionController','AdvanceAmountController','EaseOfComplianceLWFController','NewNotificationSkilledController','ContractLabourController','AccidentController','MaternitybenefitController'];
        if (!in_array($controllerShort, $allowedControllers)) {
            return back()->withErrors(['controller' => 'Invalid controller selected.']);
        }
        // Step 7: Build full class name
        $controllerClass = "App\\Http\\Controllers\\{$controllerShort}";

        // Step 8: Instantiate the controller (auto resolves constructor dependencies)
        $controllerInstance = app($controllerClass);
        // Step 9: Check method exists

        if (!method_exists($controllerInstance, $method)) {
            return back()->withErrors(['method' => 'Invalid method selected.']);
        }


        // // ✅ Step 6: Dispatch the job
        // UploadFileJob::dispatch(
        //     $filePath,
        //     $formData,
        //     $userId,
        //     $controllerInstance,
        //     $method
        // );

    
        // Step 10: Call the method and return response
        $response = call_user_func_array([$controllerInstance, $method], [
            $filePath,
            $formData,
            $userId
        ]);


        // Step 11: Return success
        return back()->with('success', 'File processed successfully');
    }
}
