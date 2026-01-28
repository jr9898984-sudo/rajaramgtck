<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PdfRegistrationService
{
public function saveOrUpdatePdfRegistration(array $registrationData, $existingPdf = null, $formType = null, $name = null)
{
    if ($existingPdf) {
        // Update
        $registrationData['update_record_date'] = Carbon::now()->format('Y-m-d');
        $registrationData['updated_at'] = now();

        DB::table('pdf_registrations')
            ->where('pdf_registration_id', $existingPdf->pdf_registration_id)
            ->update($registrationData);

        $pdfRegistrationId = $existingPdf->pdf_registration_id;
    } else {
        // Insert
                dd(2);

        $registrationData['insert_record_date'] = Carbon::now()->format('Y-m-d');
        $registrationData['created_at'] = now();

        $pdfRegistrationId = DB::table('pdf_registrations')
            ->insertGetId($registrationData);
    }

    // Fetch registered_url
    $storagePath = DB::table('pdf_registrations')
        ->where('pdf_registration_id', $pdfRegistrationId)
        ->value('registered_url');

        return [
        'status'  => true,
        'message' => $formType . ' generated successfully',
        $name => $storagePath
    ];
}

}