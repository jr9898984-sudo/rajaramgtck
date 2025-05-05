<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\ContentRegister;

class MaternitySampleExcel implements FromCollection, WithHeadings
{
    public function collection()
    {
        return collect([]);
    }

    /**
     * Return both technical keys and user-friendly labels as header rows.
     */
    public function headings(): array
    {
        $contentRegister = ContentRegister::where('page_name', 'maternity-benefit')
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
