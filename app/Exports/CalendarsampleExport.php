<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\ContentRegister;
use Illuminate\Support\Collection;

class CalendarsampleExport implements FromCollection, WithHeadings
{
    /**
     * Fetches and returns calendar data.
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
      
        $contentRegisterValues = [];
        $contentRegister = ContentRegister::where('page_name', 'calender')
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
    

    public function headings(): array
    {
       
        $contentRegisterValues = [];
        $contentRegister = ContentRegister::where('page_name', 'calender')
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
        $separatedKeys = [];
        
        foreach ($decodedContentsValues as $entry) {
            $separatedKeys[] = array_keys($entry);   // Get the keys (headers)
        }

        
        // Return an empty array if no headers are found
        return $separatedKeys[0];


    }
}
