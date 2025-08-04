<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\AttendanceController;

class TransferAttendanceData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:transfer';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Transfer active AttendanceRegister records to monthly_attendance_records and daily_attendance_register';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting attendance data transfer...');

        try {
            // Create controller instance with required dependencies
            $s3Controller = app(\App\Http\Controllers\S3FileUploadController::class);
            $pdfController = app(\App\Http\Controllers\AllPdfGenrationForms::class);

            $attendanceController = new AttendanceController($s3Controller, $pdfController);

            // Call the transfer method
            $response = $attendanceController->atttransferData();

            // Get the response data
            $responseData = $response->getData();

            if ($responseData->status === 'success') {
                $this->info('✅ ' . $responseData->message);
                return Command::SUCCESS;
            } else {
                $this->error('❌ ' . $responseData->message);
                return Command::FAILURE;
            }

        } catch (\Exception $e) {
            $this->error('❌ Transfer failed: ' . $e->getMessage());
            $this->error('Stack trace: ' . $e->getTraceAsString());
            return Command::FAILURE;
        }
    }
}
