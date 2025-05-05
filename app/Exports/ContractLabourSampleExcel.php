<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\ContentRegister;

class ContractLabourSampleExcel implements FromCollection, WithHeadings
{
    public function collection()
    {
        // No data rows, just headers
        return collect([]);
    }

    /**
     * Extract and return the keys (technical headers) from the JSON content.
     */
    public function headings(): array
    {
        $contentRegister = ContentRegister::where('page_name', 'contract-labour')
            ->where('is_active', '1')
            ->first();

        if (!$contentRegister || empty($contentRegister->header_details)) {
            return []; // No headers found
        }

        $decodedContent = json_decode($contentRegister->header_details, true);

        if (!is_array($decodedContent)) {
            return []; // Invalid JSON
        }

        // Return only the keys (e.g., emp_name, dob, etc.)
        return [
            array_keys($decodedContent),   // Row 1: Technical keys
            array_values($decodedContent), // Row 2: User-facing labels
        ];
    }
}
