<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Jobs\UploadFileJob;
use Illuminate\Support\Str;

class UploadFileController extends Controller
{
    public function upload(Request $request)
    {
        // Step 1: Validate input
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv',
            'companySelect' => 'required|string',
            'entitySelect' => 'required|string',
            'branchSelect' => 'required|string',
            'date_range' => 'required',
            'controller' => 'required|string',
            'method' => 'required|string',
        ]);

        // Step 2: Store uploaded file
        $filePath = $request->file('file')->store('common_uploads');

        // Step 3: Collect additional form data
        $formData = [
            'companySelect' => $request->input('companySelect'),
            'entitySelect' => $request->input('entitySelect'),
            'branchSelect' => $request->input('branchSelect'),
            'date_range' => $request->input('date_range'),
        ];

        // Step 4: Get current user ID
        $userId = optional($request->user())->id ?? 0;

        // Step 5: Dynamically build controller and method
        $controllerShort = Str::studly($request->input('controller')); // e.g., AttendanceController
        $method = $request->input('method'); // e.g., processUpload

        // Step 6: Allow only specific controllers
        $allowedControllers = [
            'AttendanceController',
            'PayRegReportController',
            'ChildLabourController',
            'SuspensionController',
            'AdvanceAmountController',
            'EaseOfComplianceLWFController',
            'NewNotificationSkilledController',
            'ContractLabourController',
            'AccidentController',
            'MaternitybenefitController',
        ];

        if (!in_array($controllerShort, $allowedControllers)) {
            return back()->withErrors(['controller' => 'Invalid controller selected.']);
        }

        // Build full controller class path
        $controllerClass = "App\\Http\\Controllers\\{$controllerShort}";

        // Step 7: Dispatch job to queue
        UploadFileJob::dispatch(
            $filePath,
            $formData,
            $userId,
            $controllerClass,
            $method
        );

        // Step 8: Return success message
        return back()->with('success', "File upload request accepted and is being processed in the background. You'll be notified by email once it's completed.");
    }
}
