<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\ContentRegister;

class PaidMaternitySampleExcel implements FromCollection, WithHeadings
{
    public function collection()
    {
        return collect([]); // No data rows, just headers
    }

    /**
     * Return both technical keys and user-friendly labels as header rows.
     */
    /**
     * Extract and return only the keys (headers) from JSON.
     */
    public function headings(): array
    {
        $contentRegister = ContentRegister::where('page_name', 'maternity-benefit-paid')
            ->where('is_active', '1')
            ->first();

        if (!$contentRegister || empty($contentRegister->header_details)) {
            return [];
        }

        $decodedContent = json_decode($contentRegister->header_details, true);

        if (!is_array($decodedContent)) {
            return [];
        }

        return [
            array_keys($decodedContent),   // Row 1: Technical keys
            array_values($decodedContent), // Row 2: User-facing labels
        ];
    }


}
