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
    public function collection()
    {
        $contentRegister = ContentRegister::where('page_name', 'employee-experience-details')
            ->where('is_active', '1')
            ->first();
    
        if (!$contentRegister) {
            return collect([]); // Return an empty collection if no data is found
        }
    
        $decodedContents = json_decode($contentRegister->header_details, true);
    
        if (!is_array($decodedContents) || empty($decodedContents)) {
            return collect([]);
        }
    
        // Extract education details from all entries
        $decodedContentsValues = array_map(function ($content) {
            return $content['experience_details'] ?? [];
        }, $decodedContents); // Now iterating over all instead of assuming [2]
    
        array_unshift($decodedContentsValues, []); // Insert an empty array at the beginning
    
        return collect(array_map('array_values', $decodedContentsValues));
    }
    
    public function headings(): array
    {
        $contentRegister = ContentRegister::where('page_name', 'employee-experience-details')
            ->where('is_active', '1')
            ->first();
    
        if (!$contentRegister) {
            return [];
        }
    
        $decodedContents = json_decode($contentRegister->header_details, true);
    
        if (!is_array($decodedContents) || empty($decodedContents)) {
            return [];
        }
    
        // Get the first available entry
        $firstContent = $decodedContents[0] ?? null;
    
        if (!isset($firstContent['experience_details']) || !is_array($firstContent['experience_details'])) {
            return [];
        }
    
        // Extract the education details headers
        $experienceHeaders = array_keys($firstContent['experience_details']);
    
        return [
            ['EXPERIENCE_DETAILS'], // Main section heading
            $experienceHeaders       // Sub-heading with actual field names
        ];
    }
    
    
    
        
    }
    