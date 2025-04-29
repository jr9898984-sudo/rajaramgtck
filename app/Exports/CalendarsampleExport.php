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
    $contentRegister = ContentRegister::where('page_name', 'calender')
        ->where('is_active', '1')
        ->first();

    if (!$contentRegister || empty($contentRegister->header_details)) {
        return collect([]); // Return an empty collection if no valid content is found
    }

    // Decode JSON content
    $decodedContent = json_decode($contentRegister->header_details, true);

    // Check if JSON decoding was successful
    if (!is_array($decodedContent)) {
        return collect([]); // Return an empty collection if decoding failed
    }

    // Extract values
    $separatedValues = array_values($decodedContent);

    return collect([$separatedValues]); // Wrap values in an array to maintain structure
}

    public function headings(): array
{
    $contentRegister = ContentRegister::where('page_name', 'calender')
        ->where('is_active', '1')
        ->first();

    if (!$contentRegister || empty($contentRegister->header_details)) {
        return []; // Return an empty array if no valid content is found
    }

    // Decode JSON content
    $decodedContent = json_decode($contentRegister->header_details, true);

    // Check if JSON decoding was successful
    if (!is_array($decodedContent)) {
        return []; // Return an empty array if decoding failed
    }

    // Return the keys (headers)
    return array_keys($decodedContent);
}

}
