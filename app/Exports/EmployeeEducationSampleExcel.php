<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use App\Models\ContentRegister;

class EmployeeEducationSampleExcel implements FromCollection, WithHeadings, WithStyles
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // No data rows, only headers
        return collect([]);
    }

    /**
     * Return headers with section label and keys
     *
     * @return array
     */
    public function headings(): array
    {
        $contentRegister = ContentRegister::where('page_name', 'employee-education-details')
            ->where('is_active', '1')
            ->first();

        if (!$contentRegister || empty($contentRegister->header_details)) {
            return [];
        }

        $decodedContent = json_decode($contentRegister->header_details, true);

        if (!is_array($decodedContent)) {
            return [];
        }

        $educationDetails = $decodedContent['education_details'] ?? $decodedContent;

        return [
            ['education_details'],          // Row 1: Section label
            array_keys($educationDetails),  // Row 2: Column headers
        ];
    }

    /**
     * Apply styles to the sheet
     */
    public function styles(Worksheet $sheet)
    {
        // Apply red font to the first row (section label)
        $sheet->getStyle('A1')->getFont()->getColor()->setRGB('FF0000');
        $sheet->getStyle('A1')->getFont()->setBold(true);

        return [];
    }
}
