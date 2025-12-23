<?php

namespace App\Http\Controllers;

use App\Models\PdfRegistration;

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

        logger()->info("PDF generation request", [
            'user_id'          => $userId,
            'branch_entity_id' => $branch_entity_id,
            'state_id'         => $state_id,
            'controller'       => $controllerShort,
            'method'           => $method,
        ]);

        $allowedControllers = [
            'AllPdfGenrationForms',
            'EaseCompliancePdfController',
            'AccidentController',
            'WorkmenForm1Controller',
            'LeaveRegisterController',
            'NilRegisterController',
            'DeductionRegisterController',
            'HaryanaController'
        ];

        if (!in_array($controllerShort, $allowedControllers)) {
            return back()->withErrors(['controller' => 'Invalid controller selected.']);
        }

        $controllerClass = "App\\Http\\Controllers\\{$controllerShort}";

        logger()->info("PDF generation request", [
            'controller_class' => $controllerClass,
        ]);

        if (!class_exists($controllerClass)) {
            return back()->withErrors(['controller' => 'Controller class not found.']);
        }

        // Validate the request data
        $request->validate([
            'branch_entity_id' => 'required|integer',
            'state_id'         => 'integer',
            'controller'       => 'required|string',
            'method'           => 'required|string',
            'formtype'         => 'string',
        ]);

        logger()->info("PDF generation request", [
            'All' => $request->all(),
        ]);
        //    $controllerClass = "App\\Http\\Controllers\\{$controllerShort}";
        //   $controllerInstance = app($controllerClass);
        //   $response = call_user_func_array([$controllerInstance, $method], [
        //                 $request]);
        //     dd($response); 




        //   $controllerClass = "App\\Http\\Controllers\\{$controllerShort}";
        //   $controllerInstance = app($controllerClass);
        //   $response = call_user_func_array([$controllerInstance, $method], [
        //                 $request]);
        //     dd($response); 
     


        // Dispatch the job for PDF generation & S3 upload
        CommonS3FileUploadJob::dispatch(
            $controllerClass,
            $method,
            $request->all(),
            optional($request->user())->toArray()
        );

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
