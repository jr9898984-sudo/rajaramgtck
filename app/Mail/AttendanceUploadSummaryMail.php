<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AttendanceUploadSummaryMail extends Mailable
{
    use Queueable, SerializesModels;

    public $inserted;
    public $updated;
    public $branchId;
    public $startDate;
    public $endDate;
    public $pdfUrl;

    public function __construct($inserted, $updated, $branchId, $startDate, $endDate, $pdfUrl)
    {
        $this->inserted = $inserted;
        $this->updated = $updated;
        $this->branchId = $branchId;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->pdfUrl = $pdfUrl;
    }

    public function build()
    {
        return $this->subject('✅ Attendance Upload Summary')
                    ->view('emails.attendance_summary');
    }
}
