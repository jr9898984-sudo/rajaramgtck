<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NationalitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $nationalities = [
            ['country_code' => 'AF', 'nationality_name' => 'Afghan'],
            ['country_code' => 'AL', 'nationality_name' => 'Albanian'],
            ['country_code' => 'DZ', 'nationality_name' => 'Algerian'],
            ['country_code' => 'US', 'nationality_name' => 'American'],
            ['country_code' => 'AO', 'nationality_name' => 'Angolan'],
            ['country_code' => 'AR', 'nationality_name' => 'Argentinian'],
            ['country_code' => 'AM', 'nationality_name' => 'Armenian'],
            ['country_code' => 'AU', 'nationality_name' => 'Australian'],
            ['country_code' => 'AT', 'nationality_name' => 'Austrian'],
            ['country_code' => 'AZ', 'nationality_name' => 'Azerbaijani'],
            ['country_code' => 'BD', 'nationality_name' => 'Bangladeshi'],
            ['country_code' => 'BY', 'nationality_name' => 'Belarusian'],
            ['country_code' => 'BE', 'nationality_name' => 'Belgian'],
            ['country_code' => 'BZ', 'nationality_name' => 'Belizean'],
            ['country_code' => 'BJ', 'nationality_name' => 'Beninese'],
            ['country_code' => 'BO', 'nationality_name' => 'Bolivian'],
            ['country_code' => 'BR', 'nationality_name' => 'Brazilian'],
            ['country_code' => 'BG', 'nationality_name' => 'Bulgarian'],
            ['country_code' => 'CA', 'nationality_name' => 'Canadian'],
            ['country_code' => 'CN', 'nationality_name' => 'Chinese'],
            ['country_code' => 'CO', 'nationality_name' => 'Colombian'],
            ['country_code' => 'HR', 'nationality_name' => 'Croatian'],
            ['country_code' => 'CU', 'nationality_name' => 'Cuban'],
            ['country_code' => 'DK', 'nationality_name' => 'Danish'],
            ['country_code' => 'EG', 'nationality_name' => 'Egyptian'],
            ['country_code' => 'FI', 'nationality_name' => 'Finnish'],
            ['country_code' => 'FR', 'nationality_name' => 'French'],
            ['country_code' => 'DE', 'nationality_name' => 'German'],
            ['country_code' => 'GH', 'nationality_name' => 'Ghanaian'],
            ['country_code' => 'GR', 'nationality_name' => 'Greek'],
            ['country_code' => 'IN', 'nationality_name' => 'Indian'],
            ['country_code' => 'ID', 'nationality_name' => 'Indonesian'],
            ['country_code' => 'IR', 'nationality_name' => 'Iranian'],
            ['country_code' => 'IQ', 'nationality_name' => 'Iraqi'],
            ['country_code' => 'IE', 'nationality_name' => 'Irish'],
            ['country_code' => 'IT', 'nationality_name' => 'Italian'],
            ['country_code' => 'JP', 'nationality_name' => 'Japanese'],
            ['country_code' => 'KE', 'nationality_name' => 'Kenyan'],
            ['country_code' => 'KR', 'nationality_name' => 'Korean'],
            ['country_code' => 'MY', 'nationality_name' => 'Malaysian'],
            ['country_code' => 'MX', 'nationality_name' => 'Mexican'],
            ['country_code' => 'MA', 'nationality_name' => 'Moroccan'],
            ['country_code' => 'NP', 'nationality_name' => 'Nepalese'],
            ['country_code' => 'NL', 'nationality_name' => 'Dutch'],
            ['country_code' => 'NZ', 'nationality_name' => 'New Zealander'],
            ['country_code' => 'NG', 'nationality_name' => 'Nigerian'],
            ['country_code' => 'PK', 'nationality_name' => 'Pakistani'],
            ['country_code' => 'PE', 'nationality_name' => 'Peruvian'],
            ['country_code' => 'PH', 'nationality_name' => 'Filipino'],
            ['country_code' => 'PL', 'nationality_name' => 'Polish'],
            ['country_code' => 'PT', 'nationality_name' => 'Portuguese'],
            ['country_code' => 'RU', 'nationality_name' => 'Russian'],
            ['country_code' => 'SA', 'nationality_name' => 'Saudi Arabian'],
            ['country_code' => 'ZA', 'nationality_name' => 'South African'],
            ['country_code' => 'ES', 'nationality_name' => 'Spanish'],
            ['country_code' => 'SE', 'nationality_name' => 'Swedish'],
            ['country_code' => 'CH', 'nationality_name' => 'Swiss'],
            ['country_code' => 'TH', 'nationality_name' => 'Thai'],
            ['country_code' => 'TR', 'nationality_name' => 'Turkish'],
            ['country_code' => 'UA', 'nationality_name' => 'Ukrainian'],
            ['country_code' => 'AE', 'nationality_name' => 'Emirati'],
            ['country_code' => 'GB', 'nationality_name' => 'British'],
            ['country_code' => 'US', 'nationality_name' => 'American'],
            ['country_code' => 'VE', 'nationality_name' => 'Venezuelan'],
            ['country_code' => 'VN', 'nationality_name' => 'Vietnamese'],
            ['country_code' => 'ZW', 'nationality_name' => 'Zimbabwean'],
        ];
        foreach ($nationalities as $nationality) {
            DB::table('nationalities')->updateOrInsert(
                ['country_code' => $nationality['country_code']], // Unique identifier
                $nationality // Data to insert or update
            );
        }
    }
}