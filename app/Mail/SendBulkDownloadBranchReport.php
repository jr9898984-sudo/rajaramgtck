<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;



class SendBulkDownloadBranchReport extends Mailable
{
     use Queueable, SerializesModels;

    public string $branchName;
    public string $stateName;
    public string $formattedMonthYear;
    public string $titlename;
    public string $finalZipPath;

    public function __construct(
        ?string $monthName,
        string $year,
        string $branchName,
        string $stateName,
        string $titlename,
        string $finalZipPath
    ) {
        $this->branchName   = $branchName;
        $this->stateName    = $stateName;
        $this->titlename    = $titlename;  
        $this->finalZipPath = $finalZipPath;

        $this->formattedMonthYear = $monthName
            ? "$monthName $year"
            : $year;
    }

    public function build()
    {
        // ✅ Safe, readable ZIP filename
        $zipName = sprintf(
            '%s_%s_ALL_PDFS.zip',
            str_replace(' ', '_', $this->branchName),
            str_replace(' ', '_', $this->formattedMonthYear)
        );

        return $this->subject(
                "Branch Report - {$this->titlename} {$this->formattedMonthYear} ({$this->branchName} - {$this->stateName})"
            )
            ->view('emails.send_bulk_report')
            ->attach($this->finalZipPath, [
                'as'   => $zipName,
                'mime' => 'application/zip',
            ]);
    }
}
