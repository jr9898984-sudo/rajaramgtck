<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UnmatchedEmployeesExport implements FromArray, WithHeadings
{
    protected $exportData;

    public function __construct(array $exportData)
    {
        $this->exportData = $exportData;
    }

    public function headings(): array
    {
        // First row is the heading
        return ['S.No', 'EMPLOYEE_ID', 'Status'];
    }

    public function array(): array
    {
        // Remove heading from data (already returned above)
        return array_slice($this->exportData, 1);
    }
}
