<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\ContentRegister;

class MaternitySampleExcel implements FromCollection, WithHeadings
{
    /**
     * Collection method returns headers from both pages.
     */
    public function collection()
    {
        return collect([]); // No data rows, just headers
    }

    /**
     * Extract and return only the keys (headers) from JSON for both pages.
     */
    public function headings(): array
    {
        // Fetch headers for 'master-holidays'
        $masterHolidaysHeaders = $this->getHeaders('maternity-benefit');

        // Process the third entry from decoded contents (assuming it's a multidimensional array)
        foreach ($decodedContents[2] as $contentOne) {
            $decodedOneContents[] = $contentOne;
        }

        $decodedContentsValues = [];
        $decodedHeaders = [];

        // Loop through the decoded content and extract headers and values
        foreach ($decodedOneContents as $index => $value) {
            if ($index === 0) {
                $decodedHeaders = array_keys($value); // Get the headers (keys)
            }
            $decodedContentsValues[] = $value; // Store the entire row of values
        }


        // Separate keys and values for better handling
        $separatedValues = [];

        foreach ($decodedContentsValues as $entry) {
            $separatedValues[] = array_values($entry); // Get the values for that entry
        }


        // Return an empty collection if no data is found
        return collect($separatedValues);
    }


    

}
