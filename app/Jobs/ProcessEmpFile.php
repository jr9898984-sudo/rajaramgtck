<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Log;
use Maatwebsite\Excel\Facades\Excel;

class ProcessEmpFile implements ShouldQueue
{
    use Queueable;

    protected $filePath;
    protected $companyId;
    protected $branchId;

    protected $entityId;

    /**
     * Create a new job instance.
     */
    public function __construct($filePath,$companyId,$entityId,$branchId)
    {
        $this->filePath = $filePath;
        $this->companyId=$companyId;
        $this->entityId=$entityId;
        $this->branchId=$branchId;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::error($this->filePath);
        $file = Storage::get($this->filePath);

        $rows = Excel::toArray([], $this->filePath);
        $sheet = $rows[0] ?? [];

        if (count($sheet) < 2) {
            // write code send email 
        }

    }
}
