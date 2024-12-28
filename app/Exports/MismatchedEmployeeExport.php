<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
// use Maatwebsite\Excel\Concerns\WithHeadings;

class MismatchedEmployeeExport implements FromCollection
{
    protected $mismatchedResults;

    public function __construct($mismatchedResults)
    {
        $this->mismatchedResults = $mismatchedResults;
    }

    public function collection()
    {
        return collect($this->mismatchedResults);
    }

    // public function headings(): array
    // {
    //     return ['Employee ID', 'Status', 'Other Details']; // Customize headings as per your data structure
    // }
}
