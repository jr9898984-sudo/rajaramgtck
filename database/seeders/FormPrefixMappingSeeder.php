<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\FormPrefixMapping;

class FormPrefixMappingSeeder extends Seeder
{
    public function run()
    {
        FormPrefixMapping::insert([
            ['form_prefix' => 'TNLW', 'directory_name' => 'TNPdfForms', 'is_active' => 1],
            ['form_prefix' => 'KALW', 'directory_name' => 'pdfFormate', 'is_active' => 1],
        ]);
    }
}
