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
            'file' => 'required|file|mimes:xlsx,xls,csv',
            'companySelect' => 'required|string',
            'entitySelect' => 'required|string',
            'branchSelect' => 'required|string',
            'date_range' => 'required',
            'controller' => 'required|string',
            'method' => 'required|string',
        ]);
        $destinationPath = public_path('storage/new_common_uploads');

        // Step 3: Create folder if not exists
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        // Step 4: Generate unique filename (or use original name)
        $filename = time() . '_' . $request->file('file')->getClientOriginalName();

        // Step 5: Move file to public folder
        $request->file('file')->move($destinationPath, $filename);

        // Step 6: Get full path and public URL
        $fullPath = $destinationPath . '/' . $filename;
        $filePath = asset('storage/new_common_uploads/' . $filename);

        // Step 2: Store uploaded file
        // $filePath = $request->file('file')->store('common_uploads');
        // dd( $filePath );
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

        // Step 7: Build full controller class path
        $controllerClass = "App\\Http\\Controllers\\{$controllerShort}";

        // Step 8: Instantiate controller
        $controllerInstance = app($controllerClass);

        // Step 9: Check if method exists
        if (!method_exists($controllerInstance, $method)) {
            return back()->withErrors(['method' => 'Invalid method selected.']);
        }

        // Step 10: Call the method and return response
        $response = call_user_func_array([$controllerInstance, $method], [
            $filePath,
            $formData,
            $userId
        ]);


        // Step 11: Return success message
        return back()->with('success', "File upload request accepted and is being processed in the background. You'll be notified by email once it's completed.");
    }
}
