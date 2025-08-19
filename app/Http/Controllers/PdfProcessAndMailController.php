<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use App\Mail\GenericUploadNotificationMail;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PdfProcessAndMailController extends Controller
{
    public function sendSuccessNotificationWithReport($reportType, Request $request)
    {
        $email = optional($request->user())->email ?? null;
        $userName = optional($request->user())->name ?? 'Valued User';

        if (empty($email)) {
            \Log::warning("Success mail not sent: no user email.");
            return;
        }

        $statesname = $request->state_id
            ? DB::table('states')->where('id', $request->state_id)->value('state_name')
            : 'N/A';

        $branchName = $request->branch_entity_id
            ? DB::table('company_branch')->where('branch_entity_id', $request->branch_entity_id)->value('branch_name')
            : 'N/A';

$PeriodicCycle = $request->filled(['start_date', 'end_date'])
                        ? $request->start_date . ' - ' . $request->end_date
                        : ($request->filled('month_year') ? $request->month_year : 'N/A');


        $subject = "$reportType PDF Generation Completed Successfully";
        $body = "✅ The PDF generation for **$reportType** has completed successfully.\n\n"
              . "📌 **State:** $statesname\n"
              . "📍 **Branch:** $branchName\n"
              . "📅 **Periodic Cycle:** {$PeriodicCycle}\n\n";

        \Log::info("Sending success email to {$email}");

        Mail::to($email)->send(new GenericUploadNotificationMail(
            $subject,
            $body,
            null,
            $userName
        ));
    }

    public function sendFailureNotificationWithReport($reportType, Request $request)
    {
        $email = optional($request->user())->email ?? null;
        $userName = optional($request->user())->name ?? 'Valued User';

        if (empty($email)) {
            \Log::warning("Failure mail not sent: no user email.");
            return;
        }

        $statesname = $request->state_id
            ? DB::table('states')->where('id', $request->state_id)->value('state_name')
            : 'N/A';

        $branchName = $request->branch_entity_id
            ? DB::table('company_branch')->where('branch_entity_id', $request->branch_entity_id)->value('branch_name')
            : 'N/A';

        $subject = "❌ $reportType PDF Generation Failed";
        $body = "❌ The PDF generation for **$reportType** has failed.\n\n"
              . "**Error:** Not generated as per your request. Please contact the tech team.\n\n"
              . "📌 **State:** $statesname\n"
              . "📍 **Branch:** $branchName\n\n"
              . "Please check and try again.";

        \Log::info("Sending failure email to {$email}");

        Mail::to($email)->cc('techsupport@greentickhr.com')->send(new GenericUploadNotificationMail(
            $subject,
            $body,
            null,
            $userName
        ));
    }
}
