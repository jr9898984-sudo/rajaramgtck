<?php  



namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use App\Models\ContentRegister;

class SampleDataExport implements FromCollection, WithHeadings
{
    // Refactored function to fetch and decode the content register
    private function getDecodedContents()
    {
        // Fetch the content register with specific conditions
        $contentRegister = ContentRegister::where('page_name', 'child-labour')
            ->where('is_active', 1)
            ->first();

        // Check if content exists
        if ($contentRegister) {
            // Decode JSON content
            $contentValues = $contentRegister->toArray();
            $decodedContents = [];

            foreach ($contentValues as $content) {
                $decodedContent = json_decode($content, true);
                if ($decodedContent !== null) {
                    $decodedContents[] = $decodedContent;
                }
            }

            return $decodedContents;
        }

        return [];
    }

    public function collection()
    {
        $decodedContents = $this->getDecodedContents();


        if (empty($decodedContents) || !isset($decodedContents[1]) || !is_array($decodedContents[1])) {
            // Additional log statement to track what's happening if no valid data is found
            \Log::debug('Decoded contents is empty or the second entry is not an array.', ['decodedContents' => $decodedContents]);

            return collect([]); // Return empty collection if no content found or second entry is not an array
        }

        // Process the second entry from decoded contents (the actual data)
        $decodedOneContents = $decodedContents[1];

        // Extract values for export
        $separatedValues = [];
        foreach ($decodedOneContents as $entry) {
            $separatedValues[] = array_values($entry); // Extract values (ignore keys)
        }

   

        return collect($separatedValues);
    }

    public function headings(): array
    {
        $decodedContents = $this->getDecodedContents();

        if (empty($decodedContents) || !isset($decodedContents[1]) || !is_array($decodedContents[1]) || empty($decodedContents[1])) {
            // Log the case when headers are not found
            \Log::debug('Headers not found. Decoded contents:', ['decodedContents' => $decodedContents]);

            return []; // Return empty array if no headers are found
        }

        // Extract headers (keys) from the first entry in the second decoded content
        $decodedOneContents = $decodedContents[1];
        return array_keys($decodedOneContents[0]); // Assuming the first element of the second entry holds the headers
    }
}
