<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use App\Models\EmployeePersonalDetail;
use App\Exports\PersonalandJobSampleExcel;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class EmployeeExport implements FromCollection, WithHeadings, WithEvents
{
    protected $companyId;
    protected $companyEntityId;
    protected $branchEntityId;

    public function __construct($companyId = null, $companyEntityId = null, $branchEntityId = null)
    {
        $this->companyId = $companyId;
        $this->companyEntityId = $companyEntityId;
        $this->branchEntityId = $branchEntityId;
    }

    public function collection()
    {
        $employees = EmployeePersonalDetail::select(
            'employee_personal_details.*',
            'emp_contact_info.*',
            'address_details.*',
            'bank_detail.*',
            'identity_information.*',
            'emp_company_table.*',
            'emp_jobs_dept_detail.*',
            'designation.designation_name as designation',
            'department.department_name as department',
           'address_details.current_address_line1 as CURRENT_ADDRESS',
            'address_details.permanent_address_line1 as PERMANENT_ADDRESS',


            // States
            'states_current.state_name as CURRENT_STATE',
            'states_permanent.state_name as PERMANENT_STATE',
            'states_work.state_name as WORKING_STATE',
            'states_statutory.state_name as STATUTORY_STATE',

            // Cities
            'cityes_current.city_name as CURRENT_CITY',
            'cityes_permanent.city_name as PERMANENT_CITY',
            'cityes_work.city_name as WORKING_CITY',
            'cityes_statutory.city_name as STATUTORY_CITY',

            // Work location fields
            'emp_work_location.working_location_code',
            'emp_work_location.statutory_location_code',
            'emp_work_location.working_location_name',
            'emp_work_location.statutory_location_name',

            // Zones
            'zones_work.zone_name as WORKING_ZONE',
            'zones_statutory.zone_name as STATUTORY_ZONE'
        )
        ->leftJoin('emp_contact_info', 'employee_personal_details.emp_per_id', '=', 'emp_contact_info.emp_personal_details_id')
        ->leftJoin('address_details', 'employee_personal_details.emp_per_id', '=', 'address_details.emp_personal_details_id')
        ->leftJoin('bank_detail', 'employee_personal_details.emp_per_id', '=', 'bank_detail.emp_personal_details_id')
        ->leftJoin('identity_information', 'employee_personal_details.emp_per_id', '=', 'identity_information.emp_personal_details_id')
        ->leftJoin('emp_company_table', 'employee_personal_details.emp_per_id', '=', 'emp_company_table.employee_personal_id')
        ->leftJoin('emp_jobs_dept_detail', 'emp_jobs_dept_detail.employee_personal_id', '=', 'emp_company_table.employee_personal_id')
        ->leftJoin('designation', 'designation.designation_id', '=', 'emp_jobs_dept_detail.designation')
        ->leftJoin('department', 'department.department_id', '=', 'emp_jobs_dept_detail.department')
        ->leftJoin('emp_work_location', 'emp_work_location.employee_personal_id', '=', 'employee_personal_details.emp_per_id')
        ->leftJoin('states as states_current', 'states_current.id', '=', 'address_details.current_state')
        ->leftJoin('states as states_permanent', 'states_permanent.id', '=', 'address_details.permanent_state')
        ->leftJoin('states as states_work', 'states_work.id', '=', 'emp_work_location.working_state')
        ->leftJoin('states as states_statutory', 'states_statutory.id', '=', 'emp_work_location.statutory_state')
        ->leftJoin('cityes as cityes_current', 'cityes_current.id', '=', 'address_details.current_city')
        ->leftJoin('cityes as cityes_permanent', 'cityes_permanent.id', '=', 'address_details.permanent_city')
        ->leftJoin('cityes as cityes_work', 'cityes_work.id', '=', 'emp_work_location.working_city')
        ->leftJoin('cityes as cityes_statutory', 'cityes_statutory.id', '=', 'emp_work_location.statutory_city')
        ->leftJoin('zones as zones_work', 'zones_work.id', '=', 'emp_work_location.working_zone')
        ->leftJoin('zones as zones_statutory', 'zones_statutory.id', '=', 'emp_work_location.statutory_zone')
        ->where('emp_company_table.is_active', 1)
        ->where('emp_company_table.company_id', $this->companyId)
        ->where('emp_company_table.company_entity_id', $this->companyEntityId)
        ->where('emp_company_table.company_branch_id', $this->branchEntityId)
        ->get();

        $sampleHeadings = (new PersonalandJobSampleExcel())->headings()[1] ?? [];

        // Map collection to match sample headings
        $collection = $employees->map(function ($emp) use ($sampleHeadings) {
            $empArray = $emp->toArray();

            // Normalize keys to UPPERCASE
            $normalizedArray = [];
            foreach ($empArray as $key => $value) {
                $normalizedArray[strtoupper($key)] = $value;
            }

            $row = [];
            foreach ($sampleHeadings as $header) {
                $value = $normalizedArray[$header] ?? '';

                // Excel-safe numeric/string conversion
                if ($value !== null && $value !== '' && (is_numeric($value) || preg_match('/^\d{6,}$/', $value))) {
                    $row[$header] = "'".$value;
                } else {
                    $row[$header] = $value ?? '';
                }
            }
            return $row;
        });

        return $collection;
    }

    public function headings(): array
    {
        return (new PersonalandJobSampleExcel())->headings();
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Merge section headers
                $sections = (new PersonalandJobSampleExcel())->headings()[0] ?? [];
                $totalColumns = count($sections);
                $i = 0;
                while ($i < $totalColumns) {
                    if (!empty($sections[$i])) {
                        $colStart = $i + 1;
                        $colEnd = $colStart;
                        while (($colEnd - 1) < $totalColumns && $sections[$colEnd - 1] === '') {
                            $colEnd++;
                        }
                        if ($colEnd > $colStart) {
                            $sheet->mergeCellsByColumnAndRow($colStart, 1, $colEnd - 1, 1);
                        }
                        $i = $colEnd - 1;
                    }
                    $i++;
                }

                // Format date columns
                $headerRow = 2;
                $dataStartRow = 3;
                $highestColumn = $sheet->getHighestColumn();
                $highestRow = $sheet->getHighestRow();
                $headers = $sheet->rangeToArray("A{$headerRow}:{$highestColumn}{$headerRow}")[0];

                foreach ($headers as $index => $header) {
                    $colIndex = $index + 1;

                    if (strpos(strtoupper($header), 'DATE') !== false) {
                        $sheet->getColumnDimensionByColumn($colIndex)->setWidth(15);

                        for ($row = $dataStartRow; $row <= $highestRow; $row++) {
                            $cellValue = $sheet->getCellByColumnAndRow($colIndex, $row)->getValue();
                            if (!empty($cellValue)) {
                                $sheet->setCellValueByColumnAndRow($colIndex, $row, Date::stringToExcel($cellValue));
                                $sheet->getStyleByColumnAndRow($colIndex, $row)
                                    ->getNumberFormat()
                                    ->setFormatCode('yyyy-mm-dd');
                            }
                        }
                    }
                }
            },
        ];
    }

    public function chunkSize(): int
    {
        return 5000;
    }
}
