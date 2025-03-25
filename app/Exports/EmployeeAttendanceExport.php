<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class EmployeeAttendanceExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    // Return the formatted data
    public function collection()
    {
        return collect($this->data);
    }

    // First row (headers) should be included as headings
    public function headings(): array
    {
        return array_keys($this->data[0] ?? []);
    }

    // Properly format the date_of_joining field
    public function map($row): array
    {
        // Check if 'date_of_joining' exists and is numeric (Excel stores dates as numbers)
        if (isset($row['date_of_joining']) && is_numeric($row['date_of_joining'])) {
            $row['date_of_joining'] = Date::excelToDateTimeObject($row['date_of_joining'])->format('d M Y');
        }

        return array_values($row);
    }
}
