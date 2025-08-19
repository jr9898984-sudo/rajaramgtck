<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Jobs\CommonS3FileUploadJob;
use App\Http\Controllers\PdfProcessAndMailController;

class FileUploadSaveDataS3Controller extends Controller
{
    public function savePDFData(Request $request)
    {
        $userId = optional($request->user())->id ?? 0;


        $branch_entity_id = $request->input('branch_entity_id');
        $state_id = $request->input('state_id');

        $controllerShort = Str::studly($request->input('controller'));
        $method = $request->input('method');

        $allowedControllers = [
            'AllPdfGenrationForms',
            'EaseCompliancePdfController',
            'AccidentController',
            'WorkmenForm1Controller',
            'LeaveRegisterController',


        ];

        if (!in_array($controllerShort, $allowedControllers)) {
            return back()->withErrors(['controller' => 'Invalid controller selected.']);
        }

        $controllerClass = "App\\Http\\Controllers\\{$controllerShort}";

        if (!class_exists($controllerClass)) {
            return back()->withErrors(['controller' => 'Controller class not found.']);
        }


        // Validate the request data
        $request->validate([
            'branch_entity_id' => 'required|integer',
            'state_id' => 'required|integer',
            'controller' => 'required|string',
            'method' => 'required|string',
        ]);

                // If you need to resolve the controller instance with dependencies
    

            //     // // ✅ Use app() to resolve controller with dependencies
            //  $controllerInstance = app($controllerClass);

            //         $response = call_user_func_array([$controllerInstance, $method], [
            //        $request
            //                         ]);

 
    //     dd($response); 

            CommonS3FileUploadJob::dispatch(
                                    $controllerClass,
                                    $method,
                                    $request->all(),
                                    optional($request->user())->toArray()
                                );

                        // CommonS3FileUploadJob::dispatch($controllerClass, $method, $request->all());

                        // // ✅ Dispatch job with controller instance
                        // CommonS3FileUploadJob::dispatch(
                        //     $branch_entity_id,
                        //     $state_id,
                        //     $userId,
                        //     $controllerInstance,
                        //     $method,
                        //     $request->all()
                        // );

        return back()->with('success', "PDF generation request submitted. You'll be notified by email once it's complete.");
    }

    
    
    protected function sendMail($type, $controllerInstance, $request)
    {
        $controllerParts = explode('\\', get_class($controllerInstance));
        $fullControllerName = end($controllerParts);
        $reportType = str_replace('Controller', '', $fullControllerName);

        $notification = new PdfProcessAndMailController();

        if ($type === 'success') {
            $notification->sendSuccessNotificationWithReport(
                $reportType,
                $request
            );
        } else {
            $notification->sendFailureNotificationWithReport(
                $reportType,
                $request
            );
        }
    }
}
