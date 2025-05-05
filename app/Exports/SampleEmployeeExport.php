<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\ContentRegister;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class SampleEmployeeExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return collect([]); // No data rows, just headers
    }
    public function headings(): array
    {
        $contentRegister = ContentRegister::where('page_name', 'attendance-register')
            ->where('is_active', '1')
            ->first();
    
        if (!$contentRegister || empty($contentRegister->header_details)) {
            return [];
        }
    
        $decodedContent = json_decode($contentRegister->header_details, true);
    
        if (!is_array($decodedContent)) {
            return [];
        }
    
        $keys = array_keys($decodedContent);
    
        // Keep all original static headers
        $staticColumns = $keys;
    
        // Add date columns from 1 to 30 April 2024 (change month/year as needed)
        $dateColumns = [];
        $month = 4;
        $year = 2024;
        $daysInMonth = 30;
    
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $dateColumns[] = Carbon::create($year, $month, $day)->format('d-m-Y');
        }
    
        // Find the position of the column after which dates should appear
        $position = array_search('EAGES_fIXED_INCLUDING_VDA', $staticColumns);
        if ($position !== false) {
            // Insert date columns after EAGES_fIXED_INCLUDING_VDA
            $staticColumns = array_merge(
                array_slice($staticColumns, 0, $position + 1),
                $dateColumns,
                array_slice($staticColumns, $position + 1)
            );
        }
    
        return $staticColumns;
    }
    
}