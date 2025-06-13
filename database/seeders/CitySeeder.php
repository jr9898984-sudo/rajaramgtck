<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\State;
use App\Models\City;

class CitySeeder extends Seeder
{
    public function run()
    {
        // firstOrCreate cities for Andhra Pradesh
        $andhraPradesh = State::where('state_name', 'Andhra Pradesh')->first();
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Amaravati']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Ananthapur']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Chittoor']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'East Godavari']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Guntur']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Kadapa']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Krishna']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Kurnool']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Nellore']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Prakasam']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Srikakulam']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Visakhapatnam']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Vizianagaram']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'West Godavari']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Tirupati']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Eluru']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Ongole']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Proddatur']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Kadiri']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Chittoor']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Alluri Sitharama Raju']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Anakapalli']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Ananthapuramu']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Annamayya']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Bapatla']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Dr. B.R. Ambedkar Konaseema']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Kakinada']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Nandyal']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'NTR']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Palnadu']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Parvathipuram Manyam']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Sri Potti Sriramulu Nellore']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Sri Sathya Sai']);
        City::firstOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Y.S.R.']);


        // firstOrCreate cities for Arunachal Pradesh
        $arunachalPradesh = State::where('state_name', 'Arunachal Pradesh')->first();
        City::firstOrCreate(['state_id' => $arunachalPradesh->id,'city_name' => 'Itanagar']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Naharlagun']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Pasighat']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Tezpur']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Bomdila']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Aalo']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Ziro']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Namsai']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Roing']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Changlang']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Yingkiong']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Tawang']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Anjaw']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Anjaw']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Dibang Valley']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'East Kameng']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'East Siang']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Kamle']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Kra Daadi']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Kurung Kumey']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Leparada']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Lohit']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Longding']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Lower Dibang Valley']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Lower Siang']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Lower Subansiri']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Pakke Kessang']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Papum Pare']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Siang']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Tirap']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Upper Siang']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Upper Subansiri']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'West Kameng']);
        City::firstOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'West Siang']);
        


        // firstOrCreate cities for Assam
        $assam = State::where('state_name', 'Assam')->first();
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Guwahati']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Dibrugarh']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Silchar']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Jorhat']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Tezpur']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Nagaon']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Bongaigaon']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Goalpara']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Diphu']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Hojai']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Sivasagar']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Barpeta']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Mangaldoi']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Cachar']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Bajali']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Baksa']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Biswanath']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Charaideo']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Chirang']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Darrang']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Dhemaji']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Dhubri']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Dima Hasao']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Golaghat']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Hailakandi']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Kamrup']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Kamrup Metro']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Karbi Anglong']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Karimganj']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Kokrajhar']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Lakhimpur']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Majuli']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Marigaon']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Nalbari']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Sonitpur']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'South Salmara Mancachar']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Tamulpur']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Tinsukia']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'Udalguri']);
        City::firstOrCreate(['state_id' => $assam->id, 'city_name' => 'West Karbi Anglong']);


        // firstOrCreate cities for Bihar
        $bihar = State::where('state_name', 'Bihar')->first();
        if ($bihar) {
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Patna']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Gaya']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Bhagalpur']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Muzaffarpur']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Darbhanga']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Purnia']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Katihar']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Samastipur']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Kishanganj']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Araria']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Arwal']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Banka']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Begusarai']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Bhagalpur']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Bhojpur']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Buxar']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Gopalganj']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Jamui']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Jehanabad']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Kaimur (Bhabua)']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Khagaria']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Lakhisarai']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Madhepura']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Madhubani']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Munger']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Nalanda']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Nawada']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Pashchim Champaran']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Patna']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Purbi Champaran']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Purnia']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Rohtas']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Saharsa']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Saran']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Sheikhpura']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Sheohar']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Sitamarhi']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Siwan']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Supaul']);
            City::firstOrCreate(['state_id' => $bihar->id, 'city_name' => 'Vaishali']);

        }

        // firstOrCreate cities for Chhattisgarh
        $chhattisgarh = State::where('state_name', 'Chhattisgarh')->first();
        if ($chhattisgarh) {
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Raipur']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Bilaspur']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Durg']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Bhilai']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Korba']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Balod']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Balodabazar-Bhatapara']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Balrampur-Ramanujganj']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Bastar']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Bemetara']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Bijapur']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Dakshin Bastar Dantewada']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Dhamtari']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Gariyaband']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Gaurela-Pendra-Marwahi']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Janjgir-Champa']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Jashpur']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Kabeerdham']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Khairagarh-Chhuikhadan-Gandai']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Kondagaon']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Korea']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Mahasamund']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Manendragarh-Chirmiri-Bharatpur(M C B)']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Mohla-Manpur-Ambagarh Chouki']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Mungeli']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Narayanpur']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Raigarh']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Rajnandgaon']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Sakti']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Sarangarh-Bilaigarh']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Sukma']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Surajpur']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Surguja']);
            City::firstOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Uttar Bastar Kanker']);

        }// firstOrCreate cities for Goa
        $goa = State::where('state_name', 'Goa')->first();
        City::firstOrCreate(['state_id' => $goa->id, 'city_name' => 'Panaji']);
        City::firstOrCreate(['state_id' => $goa->id, 'city_name' => 'Margao']);
        City::firstOrCreate(['state_id' => $goa->id, 'city_name' => 'Vasco da Gama']);
        City::firstOrCreate(['state_id' => $goa->id, 'city_name' => 'Ponda']);
        City::firstOrCreate(['state_id' => $goa->id, 'city_name' => 'Mapusa']);
        City::firstOrCreate(['state_id' => $goa->id, 'city_name' => 'Bardez']);
        City::firstOrCreate(['state_id' => $goa->id, 'city_name' => 'North Goa']);
        City::firstOrCreate(['state_id' => $goa->id, 'city_name' => 'South Goa']);


        // firstOrCreate cities for Gujarat
        $gujarat = State::where('state_name', 'Gujarat')->first();
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Ahmedabad']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Surat']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Vadodara']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Rajkot']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Bhavnagar']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Jamnagar']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Junagadh']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Gandhinagar']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Anand']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Nadiad']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Valsad']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Dahod']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Bharuch']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Kutch']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Navsari']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Amreli']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Arvalli']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Banas Kantha']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Botad']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Chhotaudepur']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Dangs']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Devbhumi Dwarka']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Gir Somnath']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Kachchh']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Kheda']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Mahesana']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Mahisagar']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Morbi']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Narmada']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Panch Mahals']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Patan']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Porbandar']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Sabar Kantha']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Surendranagar']);
        City::firstOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Tapi']);


        // firstOrCreate cities for Haryana
        $haryana = State::where('state_name', 'Haryana')->first();
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Chandigarh']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Gurugram']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Faridabad']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Rohtak']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Hisar']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Panipat']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Karnal']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Ambala']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Sonipat']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Yamunanagar']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Bhiwani']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Panchkula']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Jind']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Fatehabad']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Sirsa']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Charkhi Dadri']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Jhajjar']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Kaithal']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Kurukshetra']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Mahendragarh']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Nuh']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Palwal']);
        City::firstOrCreate(['state_id' => $haryana->id, 'city_name' => 'Rewari']);


        // firstOrCreate cities for Himachal Pradesh
        $himachalPradesh = State::where('state_name', 'Himachal Pradesh')->first();
        City::firstOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Shimla']);
        City::firstOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Dharamshala']);
        City::firstOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Kullu']);
        City::firstOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Manali']);
        City::firstOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Solan']);
        City::firstOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Mandi']);
        City::firstOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Hamirpur']);
        City::firstOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Bilaspur']);
        City::firstOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Una']);
        City::firstOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Kinnaur']);
        City::firstOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Lahaul and Spiti']);
        City::firstOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Chamba']);
        City::firstOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Una']);
        City::firstOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Kangra']);
        City::firstOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Sirmaur']);


        // firstOrCreate cities for Jharkhand
        $jharkhand = State::where('state_name', 'Jharkhand')->first();
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Ranchi']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Jamshedpur']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Dhanbad']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Bokaro']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Deoghar']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Giridih']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Chatra']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Hazaribagh']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Palamu']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Pakur']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Ramgarh']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Latehar']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Sahibganj']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Koderma']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Dumka']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'East Singhbum']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Garhwa']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Godda']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Gumla']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Jamtara']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Khunti']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Lohardaga']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Palamu']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Sahebganj']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Saraikela Kharsawan']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Simdega']);
        City::firstOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'West Singhbhum']);


        // firstOrCreate cities for Karnataka
        $karnataka = State::where('state_name', 'Karnataka')->first();
        City::updateOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Bengaluru','alternate_city_name' => 'Bangalore']);        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Mysuru']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Mangaluru']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Hubballi']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Dharwad']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Bellary']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Tumakuru']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Kalaburagi']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Chitradurga']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Shivamogga']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Udupi']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Bidar']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Hassan']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Kolar']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Dakshina Kannada']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Bagalkote']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Ballari']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Belagavi']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Bengaluru Rural']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Bengaluru Urban']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Chamarajanagara']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Chikkaballapura']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Chikkamagaluru']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Davangere']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Gadag']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Haveri']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Kodagu']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Koppal']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Mandya']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Raichur']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Ramanagara']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Uttara Kannada']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Vijayanagar']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Vijayapura']);
        City::firstOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Yadgir']);


        // firstOrCreate cities for Kerala
        $kerala = State::where('state_name', 'Kerala')->first();
        City::firstOrCreate(['state_id' => $kerala->id, 'city_name' => 'Thiruvananthapuram']);
        City::firstOrCreate(['state_id' => $kerala->id, 'city_name' => 'Kochi']);
        City::firstOrCreate(['state_id' => $kerala->id, 'city_name' => 'Kozhikode']);
        City::firstOrCreate(['state_id' => $kerala->id, 'city_name' => 'Kollam']);
        City::firstOrCreate(['state_id' => $kerala->id, 'city_name' => 'Thrissur']);
        City::firstOrCreate(['state_id' => $kerala->id, 'city_name' => 'Malappuram']);
        City::firstOrCreate(['state_id' => $kerala->id, 'city_name' => 'Palakkad']);
        City::firstOrCreate(['state_id' => $kerala->id, 'city_name' => 'Wayanad']);
        City::firstOrCreate(['state_id' => $kerala->id, 'city_name' => 'Idukki']);
        City::firstOrCreate(['state_id' => $kerala->id, 'city_name' => 'Kottayam']);
        City::firstOrCreate(['state_id' => $kerala->id, 'city_name' => 'Alappuzha']);
        City::firstOrCreate(['state_id' => $kerala->id, 'city_name' => 'Pathanamthitta']);
        City::firstOrCreate(['state_id' => $kerala->id, 'city_name' => 'Ernakulam']);
        City::firstOrCreate(['state_id' => $kerala->id, 'city_name' => 'Kasargod']);
        City::firstOrCreate(['state_id' => $kerala->id, 'city_name' => 'Kannur']);
        City::firstOrCreate(['state_id' => $kerala->id, 'city_name' => 'Kasaragod']);


        // firstOrCreate cities for Madhya Pradesh
        $madhyaPradesh = State::where('state_name', 'Madhya Pradesh')->first();
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Bhopal']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Indore']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Gwalior']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Jabalpur']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Ujjain']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Sagar']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Dewas']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Ratlam']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Khandwa']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Mandsaur']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Satna']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Chhindwara']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Burhanpur']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Khargone']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Sehore']);

        // firstOrCreate cities for Maharashtra
        $maharashtra = State::where('state_name', 'Maharashtra')->first();
        City::updateOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Mumbai','alternate_city_name' => 'Bombay']);        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Pune']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Nagpur']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Thane']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Nashik']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Aurangabad']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Solapur']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Kolhapur']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Jalna']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Akola']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Amravati']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Dhule']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Ratnagiri']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Buldhana']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Washim']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Ahilyanagar']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Beed']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Bhandara']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Chandrapur']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Chhatrapati Sambhajinagar']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Dharashiv']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Gadchiroli']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Gondia']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Hingoli']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Jalgaon']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Latur']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Mumbai Suburban']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Nanded']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Nandurbar']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Palghar']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Parbhani']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Raigad']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Sangli']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Satara']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Sindhudurg']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Thane']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Wardha']);
        City::firstOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Yavatmal']);


        // firstOrCreate cities for Manipur
        $manipur = State::where('state_name', 'Manipur')->first();
        City::firstOrCreate(['state_id' => $manipur->id, 'city_name' => 'Imphal']);
        City::firstOrCreate(['state_id' => $manipur->id, 'city_name' => 'Thoubal']);
        City::firstOrCreate(['state_id' => $manipur->id, 'city_name' => 'Churachandpur']);
        City::firstOrCreate(['state_id' => $manipur->id, 'city_name' => 'Bishnupur']);
        City::firstOrCreate(['state_id' => $manipur->id, 'city_name' => 'Senapati']);
        City::firstOrCreate(['state_id' => $manipur->id, 'city_name' => 'Tamenglong']);
        City::firstOrCreate(['state_id' => $manipur->id, 'city_name' => 'Ukhrul']);
        City::firstOrCreate(['state_id' => $manipur->id, 'city_name' => 'Jiribam']);
        City::firstOrCreate(['state_id' => $manipur->id, 'city_name' => 'Kakching']);
        City::firstOrCreate(['state_id' => $manipur->id, 'city_name' => 'Noney']);
        City::firstOrCreate(['state_id' => $manipur->id, 'city_name' => 'Pherzawl']);
        City::firstOrCreate(['state_id' => $manipur->id, 'city_name' => 'Chandel']);
        City::firstOrCreate(['state_id' => $manipur->id, 'city_name' => 'Imphal East']);
        City::firstOrCreate(['state_id' => $manipur->id, 'city_name' => 'Imphal West']);
        City::firstOrCreate(['state_id' => $manipur->id, 'city_name' => 'Kamjong']);
        City::firstOrCreate(['state_id' => $manipur->id, 'city_name' => 'Kangpokpi']);
        City::firstOrCreate(['state_id' => $manipur->id, 'city_name' => 'Tengnoupal']);


        // firstOrCreate cities for Meghalaya
        $meghalaya = State::where('state_name', 'Meghalaya')->first();
        City::firstOrCreate(['state_id' => $meghalaya->id, 'city_name' => 'Shillong']);
        City::firstOrCreate(['state_id' => $meghalaya->id, 'city_name' => 'Tura']);
        City::firstOrCreate(['state_id' => $meghalaya->id, 'city_name' => 'Nongpoh']);
        City::firstOrCreate(['state_id' => $meghalaya->id, 'city_name' => 'Jowai']);
        City::firstOrCreate(['state_id' => $meghalaya->id, 'city_name' => 'Williamnagar']);
        City::firstOrCreate(['state_id' => $meghalaya->id, 'city_name' => 'Baghmara']);
        City::firstOrCreate(['state_id' => $meghalaya->id, 'city_name' => 'Mawkyrwat']);
        City::firstOrCreate(['state_id' => $meghalaya->id, 'city_name' => 'Nongstoin']);
        City::firstOrCreate(['state_id' => $meghalaya->id, 'city_name' => 'East Garo Hills']);
        City::firstOrCreate(['state_id' => $meghalaya->id, 'city_name' => 'West Khasi Hills']);// firstOrCreate cities for Mizoram
        $mizoram = State::where('state_name', 'Mizoram')->first();
        City::firstOrCreate(['state_id' => $mizoram->id, 'city_name' => 'Aizawl']);
        City::firstOrCreate(['state_id' => $mizoram->id, 'city_name' => 'Lunglei']);
        City::firstOrCreate(['state_id' => $mizoram->id, 'city_name' => 'Champhai']);
        City::firstOrCreate(['state_id' => $mizoram->id, 'city_name' => 'Serchhip']);
        City::firstOrCreate(['state_id' => $mizoram->id, 'city_name' => 'Lawngtlai']);
        City::firstOrCreate(['state_id' => $mizoram->id, 'city_name' => 'Kolasib']);
        City::firstOrCreate(['state_id' => $mizoram->id, 'city_name' => 'Saiha']);
        City::firstOrCreate(['state_id' => $mizoram->id, 'city_name' => 'Mamit']);
        City::firstOrCreate(['state_id' => $mizoram->id, 'city_name' => 'Hnahthial']);
        City::firstOrCreate(['state_id' => $mizoram->id, 'city_name' => 'Saitual']);
        City::firstOrCreate(['state_id' => $mizoram->id, 'city_name' => 'Siaha']);


        // firstOrCreate cities for Nagaland
        $nagaland = State::where('state_name', 'Nagaland')->first();
        City::firstOrCreate(['state_id' => $nagaland->id, 'city_name' => 'Kohima']);
        City::firstOrCreate(['state_id' => $nagaland->id, 'city_name' => 'Dimapur']);
        City::firstOrCreate(['state_id' => $nagaland->id, 'city_name' => 'Mokokchung']);
        City::firstOrCreate(['state_id' => $nagaland->id, 'city_name' => 'Tuensang']);
        City::firstOrCreate(['state_id' => $nagaland->id, 'city_name' => 'Mon']);
        City::firstOrCreate(['state_id' => $nagaland->id, 'city_name' => 'Zunheboto']);
        City::firstOrCreate(['state_id' => $nagaland->id, 'city_name' => 'Wokha']);
        City::firstOrCreate(['state_id' => $nagaland->id, 'city_name' => 'Peren']);

        // firstOrCreate cities for Odisha
        $odisha = State::where('state_name', 'Odisha')->first();
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Bhubaneswar']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Cuttack']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Rourkela']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Berhampur']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Sambalpur']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Puri']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Balasore']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Dhenkanal']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Bhadrak']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Kendrapara']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Jagatsinghpur']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Kendall']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Anugul']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Balangir']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Baleshwar']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Bargarh']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Bhadrak']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Boudh']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Deoghar']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Gajapati']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Ganjam']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Jajapur']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Jharsuguda']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Kalahandi']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Kandhamal']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Kendujhar']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Khordha']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Koraput']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Malkangiri']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Mayurbhanj']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Nabarangpur']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Nayagarh']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Nuapada']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Puri']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Rayagada']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Sonepur']);
        City::firstOrCreate(['state_id' => $odisha->id, 'city_name' => 'Sundargarh']);


        // firstOrCreate cities for Punjab
        $punjab = State::where('state_name', 'Punjab')->first();
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Chandigarh']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Amritsar']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Ludhiana']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Jalandhar']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Patiala']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Mohali']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Bathinda']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Fatehgarh Sahib']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Faridkot']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Sangrur']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Moga']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Rupnagar']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Kapurthala']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Tarn Taran']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Barnala']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Fazilka']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Ferozepur']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Gurdaspur']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Hoshiarpur']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Malerkotla']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Mansa']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Pathankot']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'S.A.S Nagar']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Shahid Bhagat Singh Nagar']);
        City::firstOrCreate(['state_id' => $punjab->id, 'city_name' => 'Sri Muktsar Sahib']);


        // firstOrCreate cities for Rajasthan
        $rajasthan = State::where('state_name', 'Rajasthan')->first();
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Jaipur']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Udaipur']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Jodhpur']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Ajmer']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Bikaner']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Kota']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Alwar']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Sikar']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Bharatpur']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Dholpur']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Jhunjhunu']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Sawai Madhopur']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Pali']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Anupgarh']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Balotra']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Banswara']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Baran']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Barmer']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Beawar']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Bhilwara']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Bundi']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Chittorgarh']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Churu']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Dausa']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Deeg']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Didwana-Kuchaman']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Dudu']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Dungarpur']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Ganganagar']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Gangapurcity']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Hanumangarh']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Jaisalmer']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Jalore']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Karauli']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Kekri']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Khairthal-Tijara']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Kotputli-Behror']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Nagaur']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Neem Ka Thana']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Phalodi']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Pratapgarh']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Rajsamand']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Salumbar']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Sanchore']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Shahpura']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Sirohi']);
        City::firstOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Tonk']);


        // firstOrCreate cities for Sikkim
        $sikkim = State::where('state_name', 'Sikkim')->first();
        City::firstOrCreate(['state_id' => $sikkim->id, 'city_name' => 'Gangtok']);
        City::firstOrCreate(['state_id' => $sikkim->id, 'city_name' => 'Namchi']);
        City::firstOrCreate(['state_id' => $sikkim->id, 'city_name' => 'Mangan']);
        City::firstOrCreate(['state_id' => $sikkim->id, 'city_name' => 'Gyalshing']);
        City::firstOrCreate(['state_id' => $sikkim->id, 'city_name' => 'Rangpo']);
        City::firstOrCreate(['state_id' => $sikkim->id, 'city_name' => 'Pakyong']);
        City::firstOrCreate(['state_id' => $sikkim->id, 'city_name' => 'Soreng']);
        City::firstOrCreate(['state_id' => $sikkim->id, 'city_name' => 'Gangtok']);
        City::firstOrCreate(['state_id' => $sikkim->id, 'city_name' => 'Gyalshing']);
        City::firstOrCreate(['state_id' => $sikkim->id, 'city_name' => 'Mangan']);
        City::firstOrCreate(['state_id' => $sikkim->id, 'city_name' => 'Namchi']);
        City::firstOrCreate(['state_id' => $sikkim->id, 'city_name' => 'Soreng']);


        // firstOrCreate cities for Tamil Nadu
        $tamilNadu = State::where('state_name', 'Tamil Nadu')->first();
        City::updateOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Chennai','alternate_city_name' => 'Madras']);        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Coimbatore']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Madurai']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Tiruchirappalli']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Tirunelveli']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Salem']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Thanjavur']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Vellore']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Kanyakumari']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Dindigul']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Tiruvallur']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Ariyalur']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Chengalpattu']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Cuddalore']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Dharmapuri']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Erode']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Kallakurichi']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Kancheepuram']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Kanniyakumari']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Karur']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Krishnagiri']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Mayiladuthurai']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Nagapattinam']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Namakkal']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Perambalur']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Pudukkottai']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Ramanathapuram']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Ranipet']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Sivaganga']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Tenkasi']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'The Nilgiris']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Theni']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Thiruvallur']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Thiruvarur']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Thoothukkudi']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Tiruppur']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Tiruvannamalai']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Viluppuram']);
        City::firstOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Virudhunagar']);


        // firstOrCreate cities for Telangana
        $telangana = State::where('state_name', 'Telangana')->first();
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Hyderabad']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Warangal']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Khammam']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Karimnagar']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Nalgonda']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Nizamabad']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Mahbubnagar']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Adilabad']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Bhadradri Kothagudem']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Hanumakonda']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Jagitial']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Jangoan']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Jayashankar Bhupalapally']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Jogulamba Gadwal']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Kamareddy']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Kumuram Bheem Asifabad']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Mahabubabad']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Mancherial']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Medak']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Medchal Malkajgiri']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Mulugu']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Nagarkurnool']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Nirmal']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Peddapalli']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Rajanna Sircilla']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Ranga Reddy']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Sangareddy']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Siddipet']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Suryapet']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Vikarabad']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Wanaparthy']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Warangal']);
        City::firstOrCreate(['state_id' => $telangana->id, 'city_name' => 'Yadadri Bhuvanagiri']);// firstOrCreate cities for Tripura
        $tripura = State::where('state_name', 'Tripura')->first();
        City::firstOrCreate(['state_id' => $tripura->id, 'city_name' => 'Agartala']);
        City::firstOrCreate(['state_id' => $tripura->id, 'city_name' => 'Tripura Sundari']);
        City::firstOrCreate(['state_id' => $tripura->id, 'city_name' => 'Unakoti']);
        City::firstOrCreate(['state_id' => $tripura->id, 'city_name' => 'Dhalai']);
        City::firstOrCreate(['state_id' => $tripura->id, 'city_name' => 'Sepahijala']);
        City::firstOrCreate(['state_id' => $tripura->id, 'city_name' => 'Khowai']);
        City::firstOrCreate(['state_id' => $tripura->id, 'city_name' => 'West Tripura']);
        City::firstOrCreate(['state_id' => $tripura->id, 'city_name' => 'South Tripura']);
        City::firstOrCreate(['state_id' => $tripura->id, 'city_name' => 'Gomati']);
        City::firstOrCreate(['state_id' => $tripura->id, 'city_name' => 'North Tripura']);
        City::firstOrCreate(['state_id' => $tripura->id, 'city_name' => 'Sepahijala']);


        // firstOrCreate cities for Uttarakhand
        $uttarakhand = State::where('state_name', 'Uttarakhand')->first();
        City::firstOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Dehradun']);
        City::firstOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Haridwar']);
        City::firstOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Nainital']);
        City::firstOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Rudraprayag']);
        City::firstOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Pauri']);
        City::firstOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Tehri']);
        City::firstOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Champawat']);
        City::firstOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Almora']);
        City::firstOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Bageshwar']);
        City::firstOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Chamoli']);
        City::firstOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Champawat']);
        City::firstOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Pauri Garhwal']);
        City::firstOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Pithoragarh']);
        City::firstOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Rudra Prayag']);
        City::firstOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Tehri Garhwal']);
        City::firstOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Udam Singh Nagar']);
        City::firstOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Uttar Kashi']);


        // firstOrCreate cities for Uttar Pradesh
        $uttarPradesh = State::where('state_name', 'Uttar Pradesh')->first();
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Lucknow']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Kanpur']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Agra']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Varanasi']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Allahabad']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Ghaziabad']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Meerut']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Agra']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Bareilly']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Aligarh']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Saharanpur']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Moradabad']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Ambedkar Nagar']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Amethi']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Amroha']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Auraiya']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Ayodhya']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Azamgarh']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Baghpat']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Ballia']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Bahraich']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Balrampur']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Banda']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Bara Banki']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Basti']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Bhadohi']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Bijnor']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Bulandshahr']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Chandauli']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Chitrakoot']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Deoria']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Etah']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Etawah']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Ghazipur']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Gonda']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Gorakhpur']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Hapur']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Hardoi']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Hathras']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Jalaun']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Jaunpur']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Jhansi']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Kannauj']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Kanpur Dehat']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Kanpur Nagar']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Kasganj']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Kaushambi']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Kheri']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Kushinagar']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Lalitpur']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Mahoba']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Mainpuri']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Mahrajganj']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Mathura']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Mau']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Mirzapur']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Muzaffarnagar']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Pilibhit']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Pratapgarh']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Prayagraj']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Rae Bareli']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Rampur']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Sambhal']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Sant Kabir Nagar']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Shahjahanpur']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Shamli']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Shrawasti']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Siddharthnagar']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Sitapur']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Sonbhadra']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Sultanpur']);
        City::firstOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Unnao']);


        // firstOrCreate cities for West Bengal
        $westBengal = State::where('state_name', 'West Bengal')->first();
        City::updateOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Kolkata','alternate_city_name' => 'Calcutta']);        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Siliguri']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Howrah']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Durgapur']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Asansol']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Bardhaman']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Bhatpara']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Bongaon']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Malda']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Murshidabad']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'North Dumdum']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'South Dumdum']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Alipurduar']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Bankura']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'North 24 Parganas']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Birbhum']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Paschim Bardhaman']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Cooch Behar']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Paschim Medinipur']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Dakshin Dinajpur']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Purba Bardhaman']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Darjeeling']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Purba Medinipur']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Hooghly']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Purulia']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Jalpaiguri']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'South 24 Parganas']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Jhargram']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Uttar Dinajpur']);
        City::firstOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Kalimpong']);


        // firstOrCreate cities for Andaman and Nicobar Islands
        $andamanNicobar = State::where('state_name', 'Andaman and Nicobar Islands')->first();
        City::firstOrCreate(['state_id' => $andamanNicobar->id, 'city_name' => 'Nicobars']);
        City::firstOrCreate(['state_id' => $andamanNicobar->id, 'city_name' => 'North And Middle Andaman']);
        City::firstOrCreate(['state_id' => $andamanNicobar->id, 'city_name' => 'South Andamans']);


        $dadraDamanDiu = State::where('state_name', 'Dadra and Nagar Haveli and Daman and Diu')->first();
        City::firstOrCreate(['state_id' => $dadraDamanDiu->id, 'city_name' => 'Dadra And Nagar Haveli']);
        City::firstOrCreate(['state_id' => $dadraDamanDiu->id, 'city_name' => 'Daman']);
        City::firstOrCreate(['state_id' => $dadraDamanDiu->id, 'city_name' => 'Diu']);

        $delhi = State::where('state_name', 'Delhi')->first();

        City::firstOrCreate(['state_id' => $delhi->id, 'city_name' => 'Central','alternate_city_name' => 'Central Delhi']);
        City::firstOrCreate(['state_id' => $delhi->id, 'city_name' => 'East']);
        City::firstOrCreate(['state_id' => $delhi->id, 'city_name' => 'New Delhi']);
        City::firstOrCreate(['state_id' => $delhi->id, 'city_name' => 'North']);
        City::firstOrCreate(['state_id' => $delhi->id, 'city_name' => 'North East']);
        City::firstOrCreate(['state_id' => $delhi->id, 'city_name' => 'North West']);
        City::firstOrCreate(['state_id' => $delhi->id, 'city_name' => 'Shahdara']);
        City::firstOrCreate(['state_id' => $delhi->id, 'city_name' => 'South']);
        City::firstOrCreate(['state_id' => $delhi->id, 'city_name' => 'South East']);
        City::firstOrCreate(['state_id' => $delhi->id, 'city_name' => 'South West']);
        City::firstOrCreate(['state_id' => $delhi->id, 'city_name' => 'West']);

        $jammuKashmir = State::where('state_name', 'Jammu and Kashmir')->first();
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Anantnag']);
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Bandipora']);
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Baramulla']);
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Budgam']);
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Doda']);
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Ganderbal']);
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Jammu']);
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Kathua']);
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Kishtwar']);
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Kulgam']);
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Kupwara']);
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Poonch']);
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Pulwama']);
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Rajouri']);
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Ramban']);
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Reasi']);
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Samba']);
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Shopian']);
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Srinagar']);
        City::firstOrCreate(['state_id' => $jammuKashmir->id, 'city_name' => 'Udhampur']);

        $lakshadweep = State::where('state_name', 'Lakshadweep')->first();
        City::firstOrCreate(['state_id' => $lakshadweep->id, 'city_name' => 'Lakshadweep District']);

        $ladakh = State::where('state_name', 'Ladakh')->first();
        City::firstOrCreate(['state_id' => $ladakh->id, 'city_name' => 'Kargil']);
        City::firstOrCreate(['state_id' => $ladakh->id, 'city_name' => 'Leh Ladakh']);


        $madhyaPradesh = State::where('state_name', 'Madhya Pradesh')->first();
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Agar-Malwa']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Alirajpur']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Anuppur']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Ashoknagar']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Balaghat']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Barwani']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Betul']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Chhatarpur']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Damoh']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Datia']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Dhar']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Dindori']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Guna']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Harda']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Jhabua']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Katni']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'East Nimar']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'West Nimar']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'MAUGANJ']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Maihar']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Mandla']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Morena']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Narmadapuram']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Narsimhapur']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Neemuch']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Niwari']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Rewa']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Seoni']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Pandhurna']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Panna']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Raisen']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Rajgarh']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Ratlam']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Shahdol']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Shajapur']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Sheopur']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Shivpuri']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Sidhi']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Singrauli']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Tikamgarh']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Umaria']);
        City::firstOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Vidisha']);


        $puducherry = State::where('state_name', 'Puducherry')->first();
        City::firstOrCreate(['state_id' => $puducherry->id, 'city_name' => 'Karaikal']);
        City::firstOrCreate(['state_id' => $puducherry->id, 'city_name' => 'Puducherry']);

    }
}
?>