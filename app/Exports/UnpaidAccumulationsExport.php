<?php

namespace App\Exports;

use App\Models\UnpaidAccumulation;
use App\Models\ContentRegister;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class UnpaidAccumulationsExport implements FromCollection, WithHeadings, WithEvents
{
    protected $requiredHeaderIndexes = [];
    protected $headerRow = [];
    
    public function collection()
    {
        // Return empty rows — just exporting header info
        return collect([]);
    }

    public function headings(): array
    {
        $contentRegister = ContentRegister::where('page_name', 'unpaid-accumulations')
            ->where('is_active', '1')
            ->first();

        if (!$contentRegister || empty($contentRegister->header_details)) {
            return []; // fallback
        }

        $decodedContent = json_decode($contentRegister->header_details, true);

        if (!is_array($decodedContent)) {
            return [];
        }

        $index = 0;
        foreach ($decodedContent as $field => $rule) {
            $this->headerRow[] = $field;

            if (strtolower(trim($rule)) === 'required') {
                $this->requiredHeaderIndexes[] = $index;
            }

            $index++;
        }

        return $this->headerRow;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                foreach ($this->requiredHeaderIndexes as $index) {
                    $columnLetter = Coordinate::stringFromColumnIndex($index + 1);
                    $cell = $columnLetter . '1'; // Row 1 = header

                    $event->sheet->getDelegate()->getStyle($cell)->applyFromArray([
                        'font' => [
                            'color' => ['rgb' => 'FF0000'],
                            'bold' => true,
                        ],
                    ]);
                }
            },
        ];
    }


}