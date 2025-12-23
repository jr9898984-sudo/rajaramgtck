<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\ContentRegister;

class DeductionRegisterExport implements FromCollection, WithHeadings
{
    /**
     * Return an empty collection because we only need headers.
     */
    public function collection()
    {
        return collect([]); // No data rows
    }

    /**
     * Extract and return headers from the JSON stored in ContentRegister.
     */
    public function headings(): array
    {
        $contentRegister = ContentRegister::where('page_name', 'deduction-register')
            ->where('is_active', 1)
            ->first();

        if (!$contentRegister) {
            return []; // No active content found
        }

        $decodedContent = json_decode($contentRegister->header_details, true);

        if (!is_array($decodedContent) || empty($decodedContent)) {
            return []; // Invalid or empty JSON
        }

        // Return only the keys as column headers
        return array_keys($decodedContent);
    }
}
