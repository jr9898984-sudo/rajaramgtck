<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendBranchStateZipMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $zipPath;
    public string $branchName;
    public string $stateName;
    public string $formattedMonthYear;
    public string $titlename;
    public int $totalFiles;

    /**
     * Create a new message instance.
     *
     * @param string $zipPath Path to the ZIP file to attach
     * @param string|null $month Month number (01-12), nullable for yearly reports
     * @param string $year Year (e.g., 2025)
     * @param string $branchName Branch name
     * @param string $stateName State name
     * @param string $titlename Occurrence name
     * @param int $totalFiles Total number of PDF files included
     */
    public function __construct(
        string $zipPath,
        ?string $month,
        string $year,
        string $branchName,
        string $stateName,
        string $titlename,
        int $totalFiles
    ) {
        $this->zipPath = $zipPath;
        $this->branchName = $branchName;
        $this->stateName = $stateName;
        $this->titlename = $titlename;
        $this->totalFiles = $totalFiles;

        // Handle month/year formatting
        if ($month) {
            $this->formattedMonthYear = date('F, Y', strtotime("$year-$month-01")); // Monthly
        } else {
            $this->formattedMonthYear = $year; // Yearly
        }
    }

    /**
     * Build the email message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject("Branch Report - {$this->titlename} {$this->formattedMonthYear} ({$this->branchName} - {$this->stateName})")
                    ->view('emails.branch_state_zip_report') // Blade view
                    ->attach($this->zipPath, [
                        'as' => "branch_report_{$this->formattedMonthYear} ({$this->branchName} - {$this->stateName}).zip",
                        'mime' => 'application/zip',
                    ])
                    ->with([
                        'formattedMonthYear' => $this->formattedMonthYear,
                        'branchName' => $this->branchName,
                        'stateName' => $this->stateName,
                        'titlename' => $this->titlename,
                        'totalFiles' => $this->totalFiles,
                    ]);
    }
}
