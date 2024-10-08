<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\State;
use App\Models\City;

class CitySeeder extends Seeder
{
    public function run()
    {
        // updateOrCreate cities for Andhra Pradesh
        $andhraPradesh = State::where('state_name', 'Andhra Pradesh')->first();
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Amaravati']);
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Ananthapur']);
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Chittoor']);
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'East Godavari']);
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Guntur']);
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Kadapa']);
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Krishna']);
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Kurnool']);
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Nellore']);
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Prakasam']);
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Srikakulam']);
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Visakhapatnam']);
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Vizianagaram']);
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'West Godavari']);
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Tirupati']);
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Eluru']);
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Ongole']);
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Proddatur']);
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Kadiri']);
        City::updateOrCreate(['state_id' => $andhraPradesh->id, 'city_name' => 'Chittoor']);

        // updateOrCreate cities for Arunachal Pradesh
        $arunachalPradesh = State::where('state_name', 'Arunachal Pradesh')->first();
        City::updateOrCreate(['state_id' => $arunachalPradesh->id,'city_name' => 'Itanagar']);
        City::updateOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Naharlagun']);
        City::updateOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Pasighat']);
        City::updateOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Tezpur']);
        City::updateOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Bomdila']);
        City::updateOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Aalo']);
        City::updateOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Ziro']);
        City::updateOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Namsai']);
        City::updateOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Roing']);
        City::updateOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Changlang']);
        City::updateOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Yingkiong']);
        City::updateOrCreate(['state_id' => $arunachalPradesh->id, 'city_name' => 'Tawang']);

        // updateOrCreate cities for Assam
        $assam = State::where('state_name', 'Assam')->first();
        City::updateOrCreate(['state_id' => $assam->id, 'city_name' => 'Guwahati']);
        City::updateOrCreate(['state_id' => $assam->id, 'city_name' => 'Dibrugarh']);
        City::updateOrCreate(['state_id' => $assam->id, 'city_name' => 'Silchar']);
        City::updateOrCreate(['state_id' => $assam->id, 'city_name' => 'Jorhat']);
        City::updateOrCreate(['state_id' => $assam->id, 'city_name' => 'Tezpur']);
        City::updateOrCreate(['state_id' => $assam->id, 'city_name' => 'Nagaon']);
        City::updateOrCreate(['state_id' => $assam->id, 'city_name' => 'Bongaigaon']);
        City::updateOrCreate(['state_id' => $assam->id, 'city_name' => 'Goalpara']);
        City::updateOrCreate(['state_id' => $assam->id, 'city_name' => 'Diphu']);
        City::updateOrCreate(['state_id' => $assam->id, 'city_name' => 'Hojai']);
        City::updateOrCreate(['state_id' => $assam->id, 'city_name' => 'Sivasagar']);
        City::updateOrCreate(['state_id' => $assam->id, 'city_name' => 'Barpeta']);
        City::updateOrCreate(['state_id' => $assam->id, 'city_name' => 'Mangaldoi']);
        City::updateOrCreate(['state_id' => $assam->id, 'city_name' => 'Cachar']);

        // updateOrCreate cities for Bihar
        $bihar = State::where('state_name', 'Bihar')->first();
        if ($bihar) {
            City::updateOrCreate(['state_id' => $bihar->id, 'city_name' => 'Patna']);
            City::updateOrCreate(['state_id' => $bihar->id, 'city_name' => 'Gaya']);
            City::updateOrCreate(['state_id' => $bihar->id, 'city_name' => 'Bhagalpur']);
            City::updateOrCreate(['state_id' => $bihar->id, 'city_name' => 'Muzaffarpur']);
            City::updateOrCreate(['state_id' => $bihar->id, 'city_name' => 'Darbhanga']);
            City::updateOrCreate(['state_id' => $bihar->id, 'city_name' => 'Purnia']);
            City::updateOrCreate(['state_id' => $bihar->id, 'city_name' => 'Katihar']);
            City::updateOrCreate(['state_id' => $bihar->id, 'city_name' => 'Samastipur']);
            City::updateOrCreate(['state_id' => $bihar->id, 'city_name' => 'Kishanganj']);
        }

        // updateOrCreate cities for Chhattisgarh
        $chhattisgarh = State::where('state_name', 'Chhattisgarh')->first();
        if ($chhattisgarh) {
            City::updateOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Raipur']);
            City::updateOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Bilaspur']);
            City::updateOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Durg']);
            City::updateOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Bhilai']);
            City::updateOrCreate(['state_id' => $chhattisgarh->id, 'city_name' => 'Korba']);
        }
        // updateOrCreate cities for Goa
        $goa = State::where('state_name', 'Goa')->first();
        City::updateOrCreate(['state_id' => $goa->id, 'city_name' => 'Panaji']);
        City::updateOrCreate(['state_id' => $goa->id, 'city_name' => 'Margao']);
        City::updateOrCreate(['state_id' => $goa->id, 'city_name' => 'Vasco da Gama']);
        City::updateOrCreate(['state_id' => $goa->id, 'city_name' => 'Ponda']);
        City::updateOrCreate(['state_id' => $goa->id, 'city_name' => 'Mapusa']);
        City::updateOrCreate(['state_id' => $goa->id, 'city_name' => 'Bardez']);

        // updateOrCreate cities for Gujarat
        $gujarat = State::where('state_name', 'Gujarat')->first();
        City::updateOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Ahmedabad']);
        City::updateOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Surat']);
        City::updateOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Vadodara']);
        City::updateOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Rajkot']);
        City::updateOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Bhavnagar']);
        City::updateOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Jamnagar']);
        City::updateOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Junagadh']);
        City::updateOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Gandhinagar']);
        City::updateOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Anand']);
        City::updateOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Nadiad']);
        City::updateOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Valsad']);
        City::updateOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Dahod']);
        City::updateOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Bharuch']);
        City::updateOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Kutch']);
        City::updateOrCreate(['state_id' => $gujarat->id, 'city_name' => 'Navsari']);

        // updateOrCreate cities for Haryana
        $haryana = State::where('state_name', 'Haryana')->first();
        City::updateOrCreate(['state_id' => $haryana->id, 'city_name' => 'Chandigarh']);
        City::updateOrCreate(['state_id' => $haryana->id, 'city_name' => 'Gurugram']);
        City::updateOrCreate(['state_id' => $haryana->id, 'city_name' => 'Faridabad']);
        City::updateOrCreate(['state_id' => $haryana->id, 'city_name' => 'Rohtak']);
        City::updateOrCreate(['state_id' => $haryana->id, 'city_name' => 'Hisar']);
        City::updateOrCreate(['state_id' => $haryana->id, 'city_name' => 'Panipat']);
        City::updateOrCreate(['state_id' => $haryana->id, 'city_name' => 'Karnal']);
        City::updateOrCreate(['state_id' => $haryana->id, 'city_name' => 'Ambala']);
        City::updateOrCreate(['state_id' => $haryana->id, 'city_name' => 'Sonipat']);
        City::updateOrCreate(['state_id' => $haryana->id, 'city_name' => 'Yamunanagar']);
        City::updateOrCreate(['state_id' => $haryana->id, 'city_name' => 'Bhiwani']);
        City::updateOrCreate(['state_id' => $haryana->id, 'city_name' => 'Panchkula']);
        City::updateOrCreate(['state_id' => $haryana->id, 'city_name' => 'Jind']);
        City::updateOrCreate(['state_id' => $haryana->id, 'city_name' => 'Fatehabad']);
        City::updateOrCreate(['state_id' => $haryana->id, 'city_name' => 'Sirsa']);

        // updateOrCreate cities for Himachal Pradesh
        $himachalPradesh = State::where('state_name', 'Himachal Pradesh')->first();
        City::updateOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Shimla']);
        City::updateOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Dharamshala']);
        City::updateOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Kullu']);
        City::updateOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Manali']);
        City::updateOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Solan']);
        City::updateOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Mandi']);
        City::updateOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Hamirpur']);
        City::updateOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Bilaspur']);
        City::updateOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Una']);
        City::updateOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Kinnaur']);
        City::updateOrCreate(['state_id' => $himachalPradesh->id, 'city_name' => 'Lahaul and Spiti']);

        // updateOrCreate cities for Jharkhand
        $jharkhand = State::where('state_name', 'Jharkhand')->first();
        City::updateOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Ranchi']);
        City::updateOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Jamshedpur']);
        City::updateOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Dhanbad']);
        City::updateOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Bokaro']);
        City::updateOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Deoghar']);
        City::updateOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Giridih']);
        City::updateOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Chatra']);
        City::updateOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Hazaribagh']);
        City::updateOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Palamu']);
        City::updateOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Pakur']);
        City::updateOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Ramgarh']);
        City::updateOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Latehar']);
        City::updateOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Sahibganj']);
        City::updateOrCreate(['state_id' => $jharkhand->id, 'city_name' => 'Koderma']);

        // updateOrCreate cities for Karnataka
        $karnataka = State::where('state_name', 'Karnataka')->first();
        City::updateOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Bengaluru']);
        City::updateOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Mysuru']);
        City::updateOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Mangaluru']);
        City::updateOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Hubballi']);
        City::updateOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Dharwad']);
        City::updateOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Bellary']);
        City::updateOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Tumakuru']);
        City::updateOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Kalaburagi']);
        City::updateOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Chitradurga']);
        City::updateOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Shivamogga']);
        City::updateOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Udupi']);
        City::updateOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Bidar']);
        City::updateOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Hassan']);
        City::updateOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Kolar']);
        City::updateOrCreate(['state_id' => $karnataka->id, 'city_name' => 'Dakshina Kannada']);

        // updateOrCreate cities for Kerala
        $kerala = State::where('state_name', 'Kerala')->first();
        City::updateOrCreate(['state_id' => $kerala->id, 'city_name' => 'Thiruvananthapuram']);
        City::updateOrCreate(['state_id' => $kerala->id, 'city_name' => 'Kochi']);
        City::updateOrCreate(['state_id' => $kerala->id, 'city_name' => 'Kozhikode']);
        City::updateOrCreate(['state_id' => $kerala->id, 'city_name' => 'Kollam']);
        City::updateOrCreate(['state_id' => $kerala->id, 'city_name' => 'Thrissur']);
        City::updateOrCreate(['state_id' => $kerala->id, 'city_name' => 'Malappuram']);
        City::updateOrCreate(['state_id' => $kerala->id, 'city_name' => 'Palakkad']);
        City::updateOrCreate(['state_id' => $kerala->id, 'city_name' => 'Wayanad']);
        City::updateOrCreate(['state_id' => $kerala->id, 'city_name' => 'Idukki']);
        City::updateOrCreate(['state_id' => $kerala->id, 'city_name' => 'Kottayam']);
        City::updateOrCreate(['state_id' => $kerala->id, 'city_name' => 'Alappuzha']);
        City::updateOrCreate(['state_id' => $kerala->id, 'city_name' => 'Pathanamthitta']);
        City::updateOrCreate(['state_id' => $kerala->id, 'city_name' => 'Ernakulam']);
        City::updateOrCreate(['state_id' => $kerala->id, 'city_name' => 'Kasargod']);

        // updateOrCreate cities for Madhya Pradesh
        $madhyaPradesh = State::where('state_name', 'Madhya Pradesh')->first();
        City::updateOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Bhopal']);
        City::updateOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Indore']);
        City::updateOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Gwalior']);
        City::updateOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Jabalpur']);
        City::updateOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Ujjain']);
        City::updateOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Sagar']);
        City::updateOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Dewas']);
        City::updateOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Ratlam']);
        City::updateOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Khandwa']);
        City::updateOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Mandsaur']);
        City::updateOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Satna']);
        City::updateOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Chhindwara']);
        City::updateOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Burhanpur']);
        City::updateOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Khargone']);
        City::updateOrCreate(['state_id' => $madhyaPradesh->id, 'city_name' => 'Sehore']);

        // updateOrCreate cities for Maharashtra
        $maharashtra = State::where('state_name', 'Maharashtra')->first();
        City::updateOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Mumbai']);
        City::updateOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Pune']);
        City::updateOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Nagpur']);
        City::updateOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Thane']);
        City::updateOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Nashik']);
        City::updateOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Aurangabad']);
        City::updateOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Solapur']);
        City::updateOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Kolhapur']);
        City::updateOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Jalna']);
        City::updateOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Akola']);
        City::updateOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Amravati']);
        City::updateOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Dhule']);
        City::updateOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Ratnagiri']);
        City::updateOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Buldhana']);
        City::updateOrCreate(['state_id' => $maharashtra->id, 'city_name' => 'Washim']);

        // updateOrCreate cities for Manipur
        $manipur = State::where('state_name', 'Manipur')->first();
        City::updateOrCreate(['state_id' => $manipur->id, 'city_name' => 'Imphal']);
        City::updateOrCreate(['state_id' => $manipur->id, 'city_name' => 'Thoubal']);
        City::updateOrCreate(['state_id' => $manipur->id, 'city_name' => 'Churachandpur']);
        City::updateOrCreate(['state_id' => $manipur->id, 'city_name' => 'Bishnupur']);
        City::updateOrCreate(['state_id' => $manipur->id, 'city_name' => 'Senapati']);
        City::updateOrCreate(['state_id' => $manipur->id, 'city_name' => 'Tamenglong']);
        City::updateOrCreate(['state_id' => $manipur->id, 'city_name' => 'Ukhrul']);
        City::updateOrCreate(['state_id' => $manipur->id, 'city_name' => 'Jiribam']);
        City::updateOrCreate(['state_id' => $manipur->id, 'city_name' => 'Kakching']);
        City::updateOrCreate(['state_id' => $manipur->id, 'city_name' => 'Noney']);
        City::updateOrCreate(['state_id' => $manipur->id, 'city_name' => 'Pherzawl']);
        City::updateOrCreate(['state_id' => $manipur->id, 'city_name' => 'Chandel']);

        // updateOrCreate cities for Meghalaya
        $meghalaya = State::where('state_name', 'Meghalaya')->first();
        City::updateOrCreate(['state_id' => $meghalaya->id, 'city_name' => 'Shillong']);
        City::updateOrCreate(['state_id' => $meghalaya->id, 'city_name' => 'Tura']);
        City::updateOrCreate(['state_id' => $meghalaya->id, 'city_name' => 'Nongpoh']);
        City::updateOrCreate(['state_id' => $meghalaya->id, 'city_name' => 'Jowai']);
        City::updateOrCreate(['state_id' => $meghalaya->id, 'city_name' => 'Williamnagar']);
        City::updateOrCreate(['state_id' => $meghalaya->id, 'city_name' => 'Baghmara']);
        City::updateOrCreate(['state_id' => $meghalaya->id, 'city_name' => 'Mawkyrwat']);
        City::updateOrCreate(['state_id' => $meghalaya->id, 'city_name' => 'Nongstoin']);

        // updateOrCreate cities for Mizoram
        $mizoram = State::where('state_name', 'Mizoram')->first();
        City::updateOrCreate(['state_id' => $mizoram->id, 'city_name' => 'Aizawl']);
        City::updateOrCreate(['state_id' => $mizoram->id, 'city_name' => 'Lunglei']);
        City::updateOrCreate(['state_id' => $mizoram->id, 'city_name' => 'Champhai']);
        City::updateOrCreate(['state_id' => $mizoram->id, 'city_name' => 'Serchhip']);
        City::updateOrCreate(['state_id' => $mizoram->id, 'city_name' => 'Lawngtlai']);
        City::updateOrCreate(['state_id' => $mizoram->id, 'city_name' => 'Kolasib']);
        City::updateOrCreate(['state_id' => $mizoram->id, 'city_name' => 'Saiha']);
        City::updateOrCreate(['state_id' => $mizoram->id, 'city_name' => 'Mamit']);

        // updateOrCreate cities for Nagaland
        $nagaland = State::where('state_name', 'Nagaland')->first();
        City::updateOrCreate(['state_id' => $nagaland->id, 'city_name' => 'Kohima']);
        City::updateOrCreate(['state_id' => $nagaland->id, 'city_name' => 'Dimapur']);
        City::updateOrCreate(['state_id' => $nagaland->id, 'city_name' => 'Mokokchung']);
        City::updateOrCreate(['state_id' => $nagaland->id, 'city_name' => 'Tuensang']);
        City::updateOrCreate(['state_id' => $nagaland->id, 'city_name' => 'Mon']);
        City::updateOrCreate(['state_id' => $nagaland->id, 'city_name' => 'Zunheboto']);
        City::updateOrCreate(['state_id' => $nagaland->id, 'city_name' => 'Wokha']);
        City::updateOrCreate(['state_id' => $nagaland->id, 'city_name' => 'Peren']);

        // updateOrCreate cities for Odisha
        $odisha = State::where('state_name', 'Odisha')->first();
        City::updateOrCreate(['state_id' => $odisha->id, 'city_name' => 'Bhubaneswar']);
        City::updateOrCreate(['state_id' => $odisha->id, 'city_name' => 'Cuttack']);
        City::updateOrCreate(['state_id' => $odisha->id, 'city_name' => 'Rourkela']);
        City::updateOrCreate(['state_id' => $odisha->id, 'city_name' => 'Berhampur']);
        City::updateOrCreate(['state_id' => $odisha->id, 'city_name' => 'Sambalpur']);
        City::updateOrCreate(['state_id' => $odisha->id, 'city_name' => 'Puri']);
        City::updateOrCreate(['state_id' => $odisha->id, 'city_name' => 'Balasore']);
        City::updateOrCreate(['state_id' => $odisha->id, 'city_name' => 'Dhenkanal']);
        City::updateOrCreate(['state_id' => $odisha->id, 'city_name' => 'Bhadrak']);
        City::updateOrCreate(['state_id' => $odisha->id, 'city_name' => 'Kendrapara']);
        City::updateOrCreate(['state_id' => $odisha->id, 'city_name' => 'Jagatsinghpur']);
        City::updateOrCreate(['state_id' => $odisha->id, 'city_name' => 'Kendall']);

        // updateOrCreate cities for Punjab
        $punjab = State::where('state_name', 'Punjab')->first();
        City::updateOrCreate(['state_id' => $punjab->id, 'city_name' => 'Chandigarh']);
        City::updateOrCreate(['state_id' => $punjab->id, 'city_name' => 'Amritsar']);
        City::updateOrCreate(['state_id' => $punjab->id, 'city_name' => 'Ludhiana']);
        City::updateOrCreate(['state_id' => $punjab->id, 'city_name' => 'Jalandhar']);
        City::updateOrCreate(['state_id' => $punjab->id, 'city_name' => 'Patiala']);
        City::updateOrCreate(['state_id' => $punjab->id, 'city_name' => 'Mohali']);
        City::updateOrCreate(['state_id' => $punjab->id, 'city_name' => 'Bathinda']);
        City::updateOrCreate(['state_id' => $punjab->id, 'city_name' => 'Fatehgarh Sahib']);
        City::updateOrCreate(['state_id' => $punjab->id, 'city_name' => 'Faridkot']);
        City::updateOrCreate(['state_id' => $punjab->id, 'city_name' => 'Sangrur']);
        City::updateOrCreate(['state_id' => $punjab->id, 'city_name' => 'Moga']);
        City::updateOrCreate(['state_id' => $punjab->id, 'city_name' => 'Rupnagar']);
        City::updateOrCreate(['state_id' => $punjab->id, 'city_name' => 'Kapurthala']);
        City::updateOrCreate(['state_id' => $punjab->id, 'city_name' => 'Tarn Taran']);

        // updateOrCreate cities for Rajasthan
        $rajasthan = State::where('state_name', 'Rajasthan')->first();
        City::updateOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Jaipur']);
        City::updateOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Udaipur']);
        City::updateOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Jodhpur']);
        City::updateOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Ajmer']);
        City::updateOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Bikaner']);
        City::updateOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Kota']);
        City::updateOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Alwar']);
        City::updateOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Sikar']);
        City::updateOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Bharatpur']);
        City::updateOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Dholpur']);
        City::updateOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Jhunjhunu']);
        City::updateOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Sawai Madhopur']);
        City::updateOrCreate(['state_id' => $rajasthan->id, 'city_name' => 'Pali']);

        // updateOrCreate cities for Sikkim
        $sikkim = State::where('state_name', 'Sikkim')->first();
        City::updateOrCreate(['state_id' => $sikkim->id, 'city_name' => 'Gangtok']);
        City::updateOrCreate(['state_id' => $sikkim->id, 'city_name' => 'Namchi']);
        City::updateOrCreate(['state_id' => $sikkim->id, 'city_name' => 'Mangan']);
        City::updateOrCreate(['state_id' => $sikkim->id, 'city_name' => 'Gyalshing']);
        City::updateOrCreate(['state_id' => $sikkim->id, 'city_name' => 'Rangpo']);
        City::updateOrCreate(['state_id' => $sikkim->id, 'city_name' => 'Pakyong']);
        City::updateOrCreate(['state_id' => $sikkim->id, 'city_name' => 'Soreng']);

        // updateOrCreate cities for Tamil Nadu
        $tamilNadu = State::where('state_name', 'Tamil Nadu')->first();
        City::updateOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Chennai']);
        City::updateOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Coimbatore']);
        City::updateOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Madurai']);
        City::updateOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Tiruchirappalli']);
        City::updateOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Tirunelveli']);
        City::updateOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Salem']);
        City::updateOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Thanjavur']);
        City::updateOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Vellore']);
        City::updateOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Kanyakumari']);
        City::updateOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Dindigul']);
        City::updateOrCreate(['state_id' => $tamilNadu->id, 'city_name' => 'Tiruvallur']);

        // updateOrCreate cities for Telangana
        $telangana = State::where('state_name', 'Telangana')->first();
        City::updateOrCreate(['state_id' => $telangana->id, 'city_name' => 'Hyderabad']);
        City::updateOrCreate(['state_id' => $telangana->id, 'city_name' => 'Warangal']);
        City::updateOrCreate(['state_id' => $telangana->id, 'city_name' => 'Khammam']);
        City::updateOrCreate(['state_id' => $telangana->id, 'city_name' => 'Karimnagar']);
        City::updateOrCreate(['state_id' => $telangana->id, 'city_name' => 'Nalgonda']);
        City::updateOrCreate(['state_id' => $telangana->id, 'city_name' => 'Nizamabad']);
        City::updateOrCreate(['state_id' => $telangana->id, 'city_name' => 'Mahbubnagar']);

        // updateOrCreate cities for Tripura
        $tripura = State::where('state_name', 'Tripura')->first();
        City::updateOrCreate(['state_id' => $tripura->id, 'city_name' => 'Agartala']);
        City::updateOrCreate(['state_id' => $tripura->id, 'city_name' => 'Tripura Sundari']);
        City::updateOrCreate(['state_id' => $tripura->id, 'city_name' => 'Unakoti']);
        City::updateOrCreate(['state_id' => $tripura->id, 'city_name' => 'Dhalai']);
        City::updateOrCreate(['state_id' => $tripura->id, 'city_name' => 'Sepahijala']);
        City::updateOrCreate(['state_id' => $tripura->id, 'city_name' => 'Khowai']);
        City::updateOrCreate(['state_id' => $tripura->id, 'city_name' => 'West Tripura']);
        City::updateOrCreate(['state_id' => $tripura->id, 'city_name' => 'South Tripura']);
        City::updateOrCreate(['state_id' => $tripura->id, 'city_name' => 'Gomati']);

        // updateOrCreate cities for Uttarakhand
        $uttarakhand = State::where('state_name', 'Uttarakhand')->first();
        City::updateOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Dehradun']);
        City::updateOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Haridwar']);
        City::updateOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Nainital']);
        City::updateOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Rudraprayag']);
        City::updateOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Pauri']);
        City::updateOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Tehri']);
        City::updateOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Champawat']);
        City::updateOrCreate(['state_id' => $uttarakhand->id, 'city_name' => 'Almora']);

        // updateOrCreate cities for Uttar Pradesh
        $uttarPradesh = State::where('state_name', 'Uttar Pradesh')->first();
        City::updateOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Lucknow']);
        City::updateOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Kanpur']);
        City::updateOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Agra']);
        City::updateOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Varanasi']);
        City::updateOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Allahabad']);
        City::updateOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Ghaziabad']);
        City::updateOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Meerut']);
        City::updateOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Agra']);
        City::updateOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Bareilly']);
        City::updateOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Aligarh']);
        City::updateOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Saharanpur']);
        City::updateOrCreate(['state_id' => $uttarPradesh->id, 'city_name' => 'Moradabad']);

        // updateOrCreate cities for West Bengal
        $westBengal = State::where('state_name', 'West Bengal')->first();
        City::updateOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Kolkata']);
        City::updateOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Siliguri']);
        City::updateOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Howrah']);
        City::updateOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Durgapur']);
        City::updateOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Asansol']);
        City::updateOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Bardhaman']);
        City::updateOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Bhatpara']);
        City::updateOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Bongaon']);
        City::updateOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Malda']);
        City::updateOrCreate(['state_id' => $westBengal->id, 'city_name' => 'Murshidabad']);
        City::updateOrCreate(['state_id' => $westBengal->id, 'city_name' => 'North Dumdum']);
        City::updateOrCreate(['state_id' => $westBengal->id, 'city_name' => 'South Dumdum']);
    }
}
?>
