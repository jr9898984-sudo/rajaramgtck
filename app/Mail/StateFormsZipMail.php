<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StateFormsZipMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $zipFileName, $branchName, $stateName, $formattedMonthYear;

    public function __construct(
        string $zipFileName,
        string $branchName,
        string $stateName,
        string $month,
        string $year
    ) {
        $this->zipFileName = $zipFileName;
        $this->branchName = $branchName;
        $this->stateName = $stateName;
        $this->formattedMonthYear = date('F Y', strtotime("$year-$month-01"));
    }

    public function build()
    {
        return $this->subject("Bulk Report - {$this->branchName} - {$this->formattedMonthYear}")
            ->view('emails.state_forms_zip')
            ->attach(storage_path("app/public/{$this->zipFileName}"))
            ->with([
                'branchName' => $this->branchName,
                'stateName' => $this->stateName,
                'formattedMonthYear' => $this->formattedMonthYear,
            ]);
    }
}
