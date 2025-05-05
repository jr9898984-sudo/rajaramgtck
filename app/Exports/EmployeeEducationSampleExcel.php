<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\ContentRegister;

class EmployeeEducationSampleExcel implements FromCollection, WithHeadings
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        // Returning an empty collection as no data rows are needed
        return collect([]); // No data rows, just headers
    }

    /**
     * Extract and return only the keys (headers) from JSON.
     */
    public function headings(): array
    {
        // Fetching the content register details for employee education
        $contentRegister = ContentRegister::where('page_name', 'employee-education-details')
            ->where('is_active', '1')
            ->first();

        // If no content found or the header details are empty
        if (!$contentRegister || empty($contentRegister->header_details)) {
            return []; // No content found
        }

        // Decoding the JSON content from header_details
        $decodedContent = json_decode($contentRegister->header_details, true);

        // If JSON is invalid or decoding fails
        if (!is_array($decodedContent)) {
            return []; // Invalid or empty JSON
        }

        // Extracting the 'education_details' part from the decoded content
        $educationDetails = $decodedContent['education_details'] ?? [];

        // Returning the header rows: the section label, keys (headers), and values
        return [
            ['education_details'],      // First row: Section label
            array_keys($educationDetails),  // Second row: Header keys (column names)
            array_values($educationDetails), // Third row: Header values (for reference or example)
        ];
    }
}
