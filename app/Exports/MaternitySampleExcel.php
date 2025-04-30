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
        
        // Fetch headers for 'maternity-benefit-paid'
        $maternityBenefitHeaders = $this->getHeaders('maternity-benefit-paid');

        // Combine both headers and return them
        return array_merge($masterHolidaysHeaders, $maternityBenefitHeaders);
    }

    /**
     * Fetch headers for a specific page.
     *
     * @param string $pageName
     * @return array
     */
    private function getHeaders($pageName)
    {
        $contentRegister = ContentRegister::where('page_name', $pageName)
            ->where('is_active', '1')
            ->first();

        if (!$contentRegister || empty($contentRegister->header_details)) {
            return []; // Return empty array if no content or header details
        }

        $decodedContent = json_decode($contentRegister->header_details, true);

        if (!is_array($decodedContent)) {
            return []; // Return empty array if JSON is invalid
        }

        return array_keys($decodedContent); // Return the keys (headers)
    }
}
