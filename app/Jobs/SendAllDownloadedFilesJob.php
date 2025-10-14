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
    protected string $month;
    protected string $year;
    protected string $branchName;
    protected string $stateName;
    protected string $recipientEmail;
    protected int $totalFiles; // ✅ new property

    /**
     * Create a new job instance.
     */
    public function __construct(array $allFiles, string $month, string $year, string $branchName, string $stateName, string $recipientEmail)
    {
        $this->allFiles = $allFiles;
        $this->month = $month;
        $this->year = $year;
        $this->branchName = $branchName;
        $this->stateName = $stateName;
        $this->recipientEmail = $recipientEmail;
        $this->totalFiles = count($allFiles); // ✅ calculate total files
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

        $zipPath = storage_path('app/temp_forms_' . time() . '.zip');
        $zip = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE) === true) {

            foreach ($this->allFiles as $file) {
                try {
                    $fileName = str_replace(['/', '\\'], '_', $file['path']);
                    $fileName = preg_replace('/^state_/', '', $fileName);
                    $fileName = basename($fileName);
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

            // Send email with ZIP and total files
            try {
                Mail::to($this->recipientEmail)->send(new SendBranchStateZipMail(
                    $zipPath,
                    $this->month,
                    $this->year,
                    $this->branchName,
                    $this->stateName,
                    $this->totalFiles // ✅ pass total files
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
