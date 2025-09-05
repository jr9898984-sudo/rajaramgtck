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

        // Check if PDF already exists for the given date range, branch_entity_id, and formtype
        $fromDateCheck = $request->input('fromDateCheck'); // Make sure this is sent from the form
        $formtype = $request->input('formtype'); // Make sure this is sent from the form
        if ($fromDateCheck && $branch_entity_id && $formtype) {
            $exists = PdfRegistration::where('formdate', $fromDateCheck)
                ->where('branch_id', $branch_entity_id)
                ->where('formtype', $formtype)
                ->exists();
            if ($exists) {
                return back()->with('success', 'A PDF file is generated successfully.');
            }
        }

        $controllerShort = Str::studly($request->input('controller'));
        $method = $request->input('method');

        logger()->info("PDF generation request", [
            'user_id' => $userId,
            'branch_entity_id' => $branch_entity_id,
            'state_id' => $state_id,
            'controller' => $controllerShort,
            'method' => $method,
        ]);


        $allowedControllers = [
            'AllPdfGenrationForms',
            'EaseCompliancePdfController',
            'AccidentController',
            'WorkmenForm1Controller',
            'LeaveRegisterController',
            'NilRegisterController',
        ];

        if (!in_array($controllerShort, $allowedControllers)) {
            return back()->withErrors(['controller' => 'Invalid controller selected.']);
        }

        $controllerClass = "App\\Http\\Controllers\\{$controllerShort}";
        logger()->info("PDF generation request", [
            'controller_class' => $controllerClass
        ]);
        if (!class_exists($controllerClass)) {
            return back()->withErrors(['controller' => 'Controller class not found.']);
        }

        // Validate the request data
        $request->validate([
            'branch_entity_id' => 'required|integer',
            'state_id' => 'integer',
            'controller' => 'required|string',
            'method' => 'required|string',
            'formtype' => 'string',
        ]);
        logger()->info("PDF generation request", [
            'All' => $request->all()
        ]);

        // $controllerInstance = app($controllerClass);

        // $response = call_user_func_array([$controllerInstance, $method], [
        //     $request
        // ]);

        // Optionally handle the $response if needed
        // For debugging, you can log the response instead of dd()
        // logger()->info('PDF generation response', ['response' => $response]);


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
