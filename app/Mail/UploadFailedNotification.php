<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\GenericUploadNotificationMail;
use App\Models\User;

class UploadFailedNotification
{
    use Queueable, SerializesModels;

    /**
     * Send upload failed email report to the user.
     *
     * @param int $userId
     * @param string|array $errors
     * @param string $reportType
     * @param int|null $companyId
     * @param int|null $entityId
     * @param int|null $branchId
     * @return void
     */
    public function uploadFailedReport($userId, $errors, $reportType, $companyId = null, $entityId = null, $branchId = null)
    {
        $user = User::find($userId);
        $email = optional($user)->email;
        $userName = optional($user)->name ?? 'User';

        if (!$email) {
            return;
        }

        // Get company and branch names
        $companyName = $companyId
            ? DB::table('company')->where('company_id', $companyId)->value('company_name')
            : 'N/A';

        $branchName = $branchId
            ? DB::table('company_branch')->where('branch_entity_id', $branchId)->value('branch_name')
            : 'N/A';

        // Format errors
        $errorDetails = is_array($errors) ? implode("\n- ", $errors) : $errors;

        // Email content (no greeting or closing)
        $subject = "$reportType Upload Failed";
        $body =  "The upload process for **$reportType** has failed.\n\n"
               . "📌 **Company:** $companyName\n"
               . "📍 **Branch:** $branchName\n\n"
               . "⚠️ **Errors:**\n- $errorDetails\n\n"
               . "Please contact the Tech Team for support.\n";

        // Send email
        Mail::to($email)->send(new GenericUploadNotificationMail(
            $subject,
            $body,
            null,
            $userName
        ));
    }
}
