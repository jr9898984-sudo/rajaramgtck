<?php

// App\Mail\AttendanceMismatchReportMail.php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AttendanceMismatchReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public $zipPath;

    public function __construct($zipPath)
    {
        $this->zipPath = $zipPath;
    }

    public function build()
    {
        return $this->subject('Employee Mismatch Report')
                    ->view('emails.attendance_mismatch') // Create this Blade view
                    ->attach($this->zipPath, [
                        'as' => 'employee_mismatch_bundle.zip',
                        'mime' => 'application/zip',
                    ]);
    }
}
