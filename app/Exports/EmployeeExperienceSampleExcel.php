<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\ContentRegister;

class EmployeeExperienceSampleExcel implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection(): Collection
    {
        $contentRegister = ContentRegister::where('page_name', 'employee-experience-details')
            ->where('is_active', '1')
            ->first();

        if (!$contentRegister || empty($contentRegister->header_details)) {
            return collect([]);
        }

        $decodedContent = json_decode($contentRegister->header_details, true);

        if (!is_array($decodedContent) || !isset($decodedContent['experience_details'])) {
            return collect([]);
        }

        $experience = $decodedContent['experience_details'];

        return collect([
            ['experience_details'],      // First row (section label)
            array_keys($experience),    // First row: headers
            array_values($experience), // Second row: values
        ]);
    }

        
    }
    