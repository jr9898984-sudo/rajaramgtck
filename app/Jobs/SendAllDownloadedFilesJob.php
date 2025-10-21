<?php

namespace App\Jobs;

use App\Mail\SendBranchStateZipMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use ZipArchive;

class SendAllDownloadedFilesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected array $allFiles;
    protected ?string $month; // Nullable for yearly reports
    protected string $year;
    protected string $branchName;
    protected string $stateName;
    protected string $recipientEmail;
    protected string $titlename;
    protected int $totalFiles;

    /**
     * Create a new job instance.
     */
    public function __construct(
        array $allFiles,
        ?string $month, // Nullable for yearly reports
        string $year,
        string $branchName,
        string $stateName,
        string $recipientEmail,
        string $titlename
    ) {
        $this->allFiles = $allFiles;
        $this->month = $month;
        $this->year = $year;
        $this->branchName = $branchName;
        $this->stateName = $stateName;
        $this->recipientEmail = $recipientEmail;
        $this->titlename = $titlename;
        $this->totalFiles = count($allFiles);
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (empty($this->allFiles)) {
            Log::warning('SendAllDownloadedFilesJob: No files found to process.');
            return;
        }

        // Generate ZIP filename safely
        $zipFileName = $this->month
            ? "forms_{$this->branchName}_{$this->stateName}_{$this->year}_{$this->month}.zip"
            : "forms_{$this->branchName}_{$this->stateName}_{$this->year}.zip";

        $zipPath = storage_path('app/' . $zipFileName);
        $zip = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE) === true) {
            foreach ($this->allFiles as $file) {
                try {
                    $fileName = basename(str_replace(['/', '\\'], '_', $file['path']));
                    if (!str_ends_with($fileName, '.pdf')) {
                        $fileName .= '.pdf';
                    }

                    $stream = Storage::disk('s3')->readStream($file['path']);
                    if (!$stream) {
                        Log::warning("Failed to read S3 stream: {$file['path']}");
                        continue;
                    }

                    $contents = stream_get_contents($stream);
                    fclose($stream);

                    if ($contents === false || empty($contents)) {
                        Log::warning("File content empty: {$file['path']}");
                        continue;
                    }

                    $zip->addFromString($fileName, $contents);
                    Log::info("Added file to ZIP: {$fileName}");
                } catch (\Throwable $e) {
                    Log::error("Error adding file {$file['path']} to ZIP: " . $e->getMessage());
                }
            }

            $zip->close();

            try {
                // Optional: Month name for email (null if yearly)
                $monthName = $this->month ? date('M', mktime(0, 0, 0, (int)$this->month, 1)) : null;

                Mail::to($this->recipientEmail)->send(new SendBranchStateZipMail(
                    $zipPath,
                    $monthName,
                    $this->year,
                    $this->branchName,
                    $this->stateName,
                    $this->titlename,
                    $this->totalFiles
                ));

                Log::info("ZIP email sent successfully to {$this->recipientEmail}");
            } catch (\Throwable $e) {
                Log::error("Failed to send ZIP email - " . $e->getMessage());
            }

            @unlink($zipPath);
        } else {
            Log::error("Failed to create ZIP at {$zipPath}");
        }
    }
}
