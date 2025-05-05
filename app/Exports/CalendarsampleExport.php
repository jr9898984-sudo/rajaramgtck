<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\ContentRegister;
use Illuminate\Support\Collection;

class CalendarsampleExport implements FromCollection, WithHeadings
{
    /**
     * Fetches and returns calendar data.
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return collect([]); // No data rows, just headers
    }

    /**
     * Extract and return only the keys (headers) from JSON.
     */
    public function headings(): array
    {
        $contentRegister = ContentRegister::where('page_name', 'calender')
            ->where('is_active', '1')
            ->first();

        if (!$contentRegister || empty($contentRegister->header_details)) {
            return []; // No content found
        }

        $decodedContent = json_decode($contentRegister->header_details, true);

        if (!is_array($decodedContent)) {
            return []; // Invalid JSON
        }

        return array_keys($decodedContent); // Only headers
    }

}
