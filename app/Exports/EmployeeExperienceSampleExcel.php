<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use App\Models\ContentRegister;
use Illuminate\Support\Collection;

class EmployeeExperienceSampleExcel implements FromCollection, WithHeadings, WithStyles
{
    /**
     * Return the data rows.
     * Since this is a sample template, we return an empty collection.
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return collect([]); // No data, only headers
    }

    /**
     * Return the headings for the Excel sheet.
     * First row is a section label, second row is the actual column headers.
     *
     * @return array
     */
    public function headings(): array
    {
        // Fetch the content for employee experience
        $contentRegister = ContentRegister::where('page_name', 'employee-experience-details')
            ->where('is_active', 1)
            ->first();

        if (!$contentRegister || empty($contentRegister->header_details)) {
            return [];
        }

        $decodedContent = json_decode($contentRegister->header_details, true);

        if (!is_array($decodedContent)) {
            return [];
        }

        // Use 'experience_details' section if it exists, otherwise use the whole decoded content
        $experienceDetails = $decodedContent['experience_details'] ?? $decodedContent;

        if (!is_array($experienceDetails)) {
            return [];
        }

        return [
            ['experience_details'],           // Row 1: Section label
            array_keys($experienceDetails),   // Row 2: Column headers
        ];
    }

    /**
     * Apply styles to the sheet.
     *
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        // Apply bold red font to the first row (section label)
        $sheet->getStyle('A1')->getFont()->setBold(true)->getColor()->setRGB('FF0000');

        // Optional: Bold the column headers (Row 2)
        $sheet->getStyle('A2:' . $sheet->getHighestColumn() . '2')->getFont()->setBold(true);

        return [];
    }
}
