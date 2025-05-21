<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use App\Models\ContentRegister;

class PersonalandJobSampleExcel implements FromCollection, WithHeadings, WithEvents
{
    protected $secondRowHeaders = [];
    protected $requiredHeaderIndexes = [];

    public function collection()
    {
        return collect([]);
    }

    public function headings(): array
    {
        $pages = [
            'personal-details',
            'contact-details',
            'address-details',
            'bank-details',
            'identity-information',
            'job-details'
        ];

        $headers = [];
        $sections = [];

        $columnIndex = 0;

        foreach ($pages as $page) {
            $contentRegister = ContentRegister::where('page_name', $page)
                ->where('is_active', '1')
                ->first();

            if ($contentRegister && !empty($contentRegister->header_details)) {
                $decodedContent = json_decode($contentRegister->header_details, true);

                if (is_array($decodedContent)) {
                    $columnNames = array_keys($decodedContent);
                    $headers[] = $columnNames;
                    $sections[] = strtoupper(str_replace('-', '_', $page));

                    // Store actual headers and track required ones
                    foreach ($decodedContent as $field => $rule) {
                        $this->secondRowHeaders[] = $field;
                        if (strtolower($rule) === 'required') {
                            $this->requiredHeaderIndexes[] = $columnIndex;
                        }
                        $columnIndex++;
                    }
                }
            }
        }

        $firstRow = [];
        $secondRow = [];

        foreach ($headers as $index => $sectionHeaders) {
            $firstRow[] = $sections[$index];
            $firstRow = array_merge($firstRow, array_fill(0, count($sectionHeaders) - 1, ''));
            $secondRow = array_merge($secondRow, $sectionHeaders);
        }

        // Save for use in styling
        $this->secondRowHeaders = $secondRow;

        return [$firstRow, $secondRow];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                foreach ($this->requiredHeaderIndexes as $index) {
                    $columnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($index + 1);
                    $cell = $columnLetter . '2'; // Second row is the actual header

                    $event->sheet->getDelegate()->getStyle($cell)->applyFromArray([
                        'font' => [
                            'color' => ['rgb' => 'FF0000'],
                            'bold' => true,
                        ],
                    ]);
                }
            }
        ];
    }
}
