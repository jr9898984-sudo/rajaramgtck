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
        $contentRegisterValues = [];
        $contentRegister = ContentRegister::where('page_name', 'employee-details')
            ->where('is_active', '1')
            ->first();

        if ($contentRegister) {
            // Convert model to array and store values
            foreach ($contentRegister->toArray() as $key => $value) {
                $contentRegisterValues[] = $value;
            }
        }

        $decodedContents = [];
        
        // Decode JSON content and store in the array
        foreach ($contentRegisterValues as $content) {
            $decodedContent = json_decode($content, true);
            $decodedContents[] = $decodedContent;
        }

        $decodedOneContents = [];
        
        // Process the third entry from decoded contents (assuming it's a multidimensional array)
        foreach ($decodedContents[2] as $contentOne) {
            $decodedOneContents[] = $contentOne;
        }

        $decodedContentsValues = [];
        
        // Combine personal and job details
        foreach ($decodedOneContents as $content) {
            $personalDetails = $content['personal_details'];
            $jobDetails = $content['job_details'];
            
            // Merge personal and job details into one array
            $mergedDetails = array_merge($personalDetails, $jobDetails);
            
            // Store the merged data
            $decodedContentsValues[] = $mergedDetails;
        }

        // Add an empty row at the beginning (this will be row 0 in Excel)
        array_unshift($decodedContentsValues, []); // Insert an empty array at the beginning

        // Separate keys and values for better handling
        $separatedValues = [];
        foreach ($decodedContentsValues as $entry) {
            $separatedValues[] = array_values($entry); // Get the values for that entry
        }

        // Return the collection of values
        return collect($separatedValues);
    }

    public function headings(): array
    {
        $contentRegisterValues = [];
        $contentRegister = ContentRegister::where('page_name', 'employee-details')
            ->where('is_active', '1')
            ->first();

        if ($contentRegister) {
            // Convert model to array and store values
            foreach ($contentRegister->toArray() as $key => $value) {
                $contentRegisterValues[] = $value;
            }
        }

        $decodedContents = [];
        
        // Decode JSON content and store in the array
        foreach ($contentRegisterValues as $content) {
            $decodedContent = json_decode($content, true);
            $decodedContents[] = $decodedContent;
        }

        $decodedOneContents = [];
        
        // Process the third entry from decoded contents (assuming it's a multidimensional array)
        foreach ($decodedContents[2] as $contentOne) {
            $decodedOneContents[] = $contentOne;
        }

        $decodedHeaders = [];

        // Get headers from the first content
        $firstContent = $decodedOneContents[0];
        $personalHeaders = array_keys($firstContent['personal_details']);  // Get personal details headers
        $jobHeaders = array_keys($firstContent['job_details']);  // Get job details headers

        // Create the first row (heading row) with "PERSONAL_DETAILS" and "JOB_DETAILS"
        $firstRow = array_merge(
            ['PERSONAL_DETAILS'],  // Personal details header
            array_fill(0, count($personalHeaders) - 1, ''),
            ['JOB_DETAILS'],  // Job details header
            array_fill(0, count($jobHeaders) - 1, '')
        );
        
        // Create the second row (sub-heading row) with actual headers
        $secondRow = array_merge($personalHeaders, $jobHeaders);
        
        // Return both rows: first row for section headers, second row for the actual headers
        return array_merge([$firstRow], [$secondRow]);
    }
    
}
