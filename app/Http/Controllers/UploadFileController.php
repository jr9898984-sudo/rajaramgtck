<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Jobs\UploadFileJob;
use Illuminate\Support\Str;


class UploadFileController extends Controller
{

public function upload(Request $request)
{
    $request->merge([
        'companySelect' => $request->input('companySelect') ?? $request->input('companyNames'),
        'entitySelect'  => $request->input('entitySelect') ?? $request->input('entityNames'),
        'branchSelect'  => $request->input('branchSelect') ?? $request->input('branchNames'),
    ]);

    // Step 1: Validate request
    $request->validate([
        'file' => 'nullable|file|mimes:xlsx,xls,csv',
        'companySelect' => 'nullable|string',
        'entitySelect' => 'nullable|string',
        'branchSelect' => 'nullable|string',
        'date_range' => 'nullable',
        'controller' => 'nullable|string',
        'method' => 'nullable|string',
    ]);
    // Step 2: Store uploaded file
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

    // Step 3: Additional form data
    $formData = [
        'companySelect' => $request->input('companySelect'),
        'entitySelect' => $request->input('entitySelect'),
        'branchSelect' => $request->input('branchSelect'),
        'date_range' => $request->input('date_range'),
    ];

    // Step 4: Current user ID
    $userId = optional($request->user())->id ?? 0;

    // ✅ Step 5: Dynamically build controller class name
    $controllerShort = Str::studly($request->input('controller')); // e.g. AttendanceController
    $method = $request->input('method'); // e.g. processUpload

    // Optional whitelist check
 // ✅ Step 6: Whitelist controller names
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
            'DeductionRegisterController',
        ];

   
    if (!in_array($controllerShort, $allowedControllers)) {
        return back()->withErrors(['controller' => 'Invalid controller selected.']);
    }

    $controllerClass = "App\\Http\\Controllers\\{$controllerShort}";


    
    // // //     // // ✅ Use app() to resolve controller with dependencies
    //  $controllerInstance = app($controllerClass);

    //         $response = call_user_func_array([$controllerInstance, $method], [
    //       $filePath, $formData, $userId            ]);

 
    //     dd($response); 

    
    // ✅ Step 6: Dispatch the job
    UploadFileJob::dispatch(
        $filePath,
        $formData,
        $userId,
        $controllerClass,
        $method
    );

return back()->with('success', "File upload request accepted. You'll be notified by email once it's complete.");

}
}
