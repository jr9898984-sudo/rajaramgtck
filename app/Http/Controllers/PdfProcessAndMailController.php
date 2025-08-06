<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use App\Mail\GenericUploadNotificationMail;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PdfProcessAndMailController extends Controller
{
    public function sendSuccessNotificationWithReport($userId, $reportType, $companyId, $entityId, $branchId)
    {
        $user = User::find($userId);
        $email = optional($user)->email;
        $userName = optional($user)->name ?? 'Valued User';

        if (!$email) return;

        $companyName = $companyId ? DB::table('company')->where('company_id', $companyId)->value('company_name') : 'N/A';
        $branchName = $branchId ? DB::table('company_branch')->where('branch_entity_id', $branchId)->value('branch_name') : 'N/A';

        $subject = "$reportType PDF Generation Completed Successfully";
        $body = "Hello $userName,\n\n"
              . "✅ The PDF generation for **$reportType** has completed successfully.\n\n"
              . "📌 **Company:** $companyName\n"
              . "📍 **Branch:** $branchName\n\n"
              . "Thank you.";

        Mail::to($email)->send(new GenericUploadNotificationMail(
            $subject,
            $body,
            null,
            $userName
        ));
    }

    public function sendFailureNotificationWithReport($userId, $reportType, $errorDetails, $companyId, $entityId, $branchId)
    {
        $user = User::find($userId);
        $email = optional($user)->email;
        $userName = optional($user)->name ?? 'Valued User';

        if (!$email) return;

        $companyName = $companyId ? DB::table('company')->where('company_id', $companyId)->value('company_name') : 'N/A';
        $branchName = $branchId ? DB::table('company_branch')->where('branch_entity_id', $branchId)->value('branch_name') : 'N/A';

        $subject = "❌ $reportType PDF Generation Failed";
        $body = "Hello $userName,\n\n"
              . "❌ The PDF generation for **$reportType** has failed.\n\n"
              . "**Error:** $errorDetails\n\n"
              . "📌 **Company:** $companyName\n"
              . "📍 **Branch:** $branchName\n\n"
              . "Please check and try again.";

        Mail::to($email)->send(new GenericUploadNotificationMail(
            $subject,
            $body,
            null,
            $userName
        ));
    }
}
