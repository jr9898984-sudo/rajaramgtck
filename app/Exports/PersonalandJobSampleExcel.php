<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\ContentRegister;

class PersonalandJobSampleExcel implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return collect([]); // No data rows, just headers
    }



    /**
     * Extract and return headers grouped by section dynamically from the database.
     */
    public function headings(): array
    {
        // Define the pages that represent different sections
        $pages = [
            'personal-details',
            'contact-details',
            'address-details',
            'bank-details',
            'identity-information',
            'job-details'
        ];

        $headers = [];
        $sections = []; // To store section names

        // Loop through each page to get headers
        foreach ($pages as $page) {
            // Query the database to fetch the content for each page
            $contentRegister = ContentRegister::where('page_name', $page)
                ->where('is_active', '1')
                ->first();

            // Check if the content exists and is valid
            if ($contentRegister && !empty($contentRegister->header_details)) {
                $decodedContent = json_decode($contentRegister->header_details, true);

                if (is_array($decodedContent)) {
                    // Extract the headers for each section (using keys from the decoded content)
                    $headers[] = array_keys($decodedContent);
                    $sections[] = strtoupper(str_replace('-', '_', $page)); // Convert page name to section header (e.g., 'PERSONAL_DETAILS')
                }
            }
        }

        // Prepare the first row (section headers)
        $firstRow = [];
        // Prepare the second row (actual column headers)
        $secondRow = [];

        // Loop through headers and section names to fill both rows
        foreach ($headers as $index => $sectionHeaders) {
            // Add section name to the first row and empty cells to align headers
            $firstRow[] = $sections[$index];
            $firstRow = array_merge($firstRow, array_fill(0, count($sectionHeaders) - 1, ''));

            // Add the actual headers to the second row
            $secondRow = array_merge($secondRow, $sectionHeaders);
        }

        // Return the first and second rows: first for section names, second for actual headers
        return [$firstRow, $secondRow];
    }

}
