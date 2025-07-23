<?php
use Maatwebsite\Excel\Concerns\FromGenerator;
use Maatwebsite\Excel\Concerns\WithHeadings;

class UnmatchedEmployeesExport implements FromGenerator, WithHeadings
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function headings(): array
    {
        return ['S.No', 'EMPLOYEE_ID', 'Status'];
    }

    public function generator(): \Generator
    {
        $i = 1;
        foreach ($this->data as $row) {
            yield [
                $i++,
                $row['EMPLOYEE_ID'] ?? 'N/A',
                $row['status'] ?? 'Unknown',
            ];
        }
    }
}
