<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\State;
use App\Models\City;

class CitySeeder extends Seeder
{
    public function run()
    {
        // Create cities for Andhra Pradesh
        $andhraPradesh = State::where('state_name', 'Andhra Pradesh')->first();
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'Amaravati']);
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'Ananthapur']);
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'Chittoor']);
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'East Godavari']);
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'Guntur']);
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'Kadapa']);
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'Krishna']);
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'Kurnool']);
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'Nellore']);
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'Prakasam']);
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'Srikakulam']);
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'Visakhapatnam']);
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'Vizianagaram']);
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'West Godavari']);
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'Tirupati']);
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'Eluru']);
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'Ongole']);
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'Proddatur']);
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'Kadiri']);
        City::create(['state_id' => $andhraPradesh->id, 'city_name' => 'Chittoor']);

        // Create cities for Arunachal Pradesh
        $arunachalPradesh = State::where('state_name', 'Arunachal Pradesh')->first();
        City::create(['state_id' => $arunachalPradesh->id, 'city_name' => 'Itanagar']);
        City::create(['state_id' => $arunachalPradesh->id, 'city_name' => 'Naharlagun']);
        City::create(['state_id' => $arunachalPradesh->id, 'city_name' => 'Pasighat']);
        City::create(['state_id' => $arunachalPradesh->id, 'city_name' => 'Tezpur']);
        City::create(['state_id' => $arunachalPradesh->id, 'city_name' => 'Bomdila']);
        City::create(['state_id' => $arunachalPradesh->id, 'city_name' => 'Aalo']);
        City::create(['state_id' => $arunachalPradesh->id, 'city_name' => 'Ziro']);
        City::create(['state_id' => $arunachalPradesh->id, 'city_name' => 'Namsai']);
        City::create(['state_id' => $arunachalPradesh->id, 'city_name' => 'Roing']);
        City::create(['state_id' => $arunachalPradesh->id, 'city_name' => 'Changlang']);
        City::create(['state_id' => $arunachalPradesh->id, 'city_name' => 'Yingkiong']);
        City::create(['state_id' => $arunachalPradesh->id, 'city_name' => 'Tawang']);

        // Create cities for Assam
        $assam = State::where('state_name', 'Assam')->first();
        City::create(['state_id' => $assam->id, 'city_name' => 'Guwahati']);
        City::create(['state_id' => $assam->id, 'city_name' => 'Dibrugarh']);
        City::create(['state_id' => $assam->id, 'city_name' => 'Silchar']);
        City::create(['state_id' => $assam->id, 'city_name' => 'Jorhat']);
        City::create(['state_id' => $assam->id, 'city_name' => 'Tezpur']);
        City::create(['state_id' => $assam->id, 'city_name' => 'Nagaon']);
        City::create(['state_id' => $assam->id, 'city_name' => 'Bongaigaon']);
        City::create(['state_id' => $assam->id, 'city_name' => 'Goalpara']);
        City::create(['state_id' => $assam->id, 'city_name' => 'Diphu']);
        City::create(['state_id' => $assam->id, 'city_name' => 'Hojai']);
        City::create(['state_id' => $assam->id, 'city_name' => 'Sivasagar']);
        City::create(['state_id' => $assam->id, 'city_name' => 'Barpeta']);
        City::create(['state_id' => $assam->id, 'city_name' => 'Mangaldoi']);
        City::create(['state_id' => $assam->id, 'city_name' => 'Cachar']);

        // Create cities for Bihar
        $bihar = State::where('state_name', 'Bihar')->first();
        if ($bihar) {
            City::create(['state_id' => $bihar->id, 'city_name' => 'Patna']);
            City::create(['state_id' => $bihar->id, 'city_name' => 'Gaya']);
            City::create(['state_id' => $bihar->id, 'city_name' => 'Bhagalpur']);
            City::create(['state_id' => $bihar->id, 'city_name' => 'Muzaffarpur']);
            City::create(['state_id' => $bihar->id, 'city_name' => 'Darbhanga']);
            City::create(['state_id' => $bihar->id, 'city_name' => 'Purnia']);
            City::create(['state_id' => $bihar->id, 'city_name' => 'Katihar']);
            City::create(['state_id' => $bihar->id, 'city_name' => 'Samastipur']);
            City::create(['state_id' => $bihar->id, 'city_name' => 'Kishanganj']);
        }
    
        // Create cities for Chhattisgarh
        $chhattisgarh = State::where('state_name', 'Chhattisgarh')->first();
        if ($chhattisgarh) {
            City::create(['state_id' => $chhattisgarh->id, 'city_name' => 'Raipur']);
            City::create(['state_id' => $chhattisgarh->id, 'city_name' => 'Bilaspur']);
            City::create(['state_id' => $chhattisgarh->id, 'city_name' => 'Durg']);
            City::create(['state_id' => $chhattisgarh->id, 'city_name' => 'Bhilai']);
            City::create(['state_id' => $chhattisgarh->id, 'city_name' => 'Korba']);
        }
        // Create cities for Goa
        $goa = State::where('state_name', 'Goa')->first();
        City::create(['state_id' => $goa->id, 'city_name' => 'Panaji']);
        City::create(['state_id' => $goa->id, 'city_name' => 'Margao']);
        City::create(['state_id' => $goa->id, 'city_name' => 'Vasco da Gama']);
        City::create(['state_id' => $goa->id, 'city_name' => 'Ponda']);
        City::create(['state_id' => $goa->id, 'city_name' => 'Mapusa']);
        City::create(['state_id' => $goa->id, 'city_name' => 'Bardez']);

        // Create cities for Gujarat
        $gujarat = State::where('state_name', 'Gujarat')->first();
        City::create(['state_id' => $gujarat->id, 'city_name' => 'Ahmedabad']);
        City::create(['state_id' => $gujarat->id, 'city_name' => 'Surat']);
        City::create(['state_id' => $gujarat->id, 'city_name' => 'Vadodara']);
        City::create(['state_id' => $gujarat->id, 'city_name' => 'Rajkot']);
        City::create(['state_id' => $gujarat->id, 'city_name' => 'Bhavnagar']);
        City::create(['state_id' => $gujarat->id, 'city_name' => 'Jamnagar']);
        City::create(['state_id' => $gujarat->id, 'city_name' => 'Junagadh']);
        City::create(['state_id' => $gujarat->id, 'city_name' => 'Gandhinagar']);
        City::create(['state_id' => $gujarat->id, 'city_name' => 'Anand']);
        City::create(['state_id' => $gujarat->id, 'city_name' => 'Nadiad']);
        City::create(['state_id' => $gujarat->id, 'city_name' => 'Valsad']);
        City::create(['state_id' => $gujarat->id, 'city_name' => 'Dahod']);
        City::create(['state_id' => $gujarat->id, 'city_name' => 'Bharuch']);
        City::create(['state_id' => $gujarat->id, 'city_name' => 'Kutch']);
        City::create(['state_id' => $gujarat->id, 'city_name' => 'Navsari']);

        // Create cities for Haryana
        $haryana = State::where('state_name', 'Haryana')->first();
        City::create(['state_id' => $haryana->id, 'city_name' => 'Chandigarh']);
        City::create(['state_id' => $haryana->id, 'city_name' => 'Gurugram']);
        City::create(['state_id' => $haryana->id, 'city_name' => 'Faridabad']);
        City::create(['state_id' => $haryana->id, 'city_name' => 'Rohtak']);
        City::create(['state_id' => $haryana->id, 'city_name' => 'Hisar']);
        City::create(['state_id' => $haryana->id, 'city_name' => 'Panipat']);
        City::create(['state_id' => $haryana->id, 'city_name' => 'Karnal']);
        City::create(['state_id' => $haryana->id, 'city_name' => 'Ambala']);
        City::create(['state_id' => $haryana->id, 'city_name' => 'Sonipat']);
        City::create(['state_id' => $haryana->id, 'city_name' => 'Yamunanagar']);
        City::create(['state_id' => $haryana->id, 'city_name' => 'Bhiwani']);
        City::create(['state_id' => $haryana->id, 'city_name' => 'Panchkula']);
        City::create(['state_id' => $haryana->id, 'city_name' => 'Jind']);
        City::create(['state_id' => $haryana->id, 'city_name' => 'Fatehabad']);
        City::create(['state_id' => $haryana->id, 'city_name' => 'Sirsa']);

        // Create cities for Himachal Pradesh
        $himachalPradesh = State::where('state_name', 'Himachal Pradesh')->first();
        City::create(['state_id' => $himachalPradesh->id, 'city_name' => 'Shimla']);
        City::create(['state_id' => $himachalPradesh->id, 'city_name' => 'Dharamshala']);
        City::create(['state_id' => $himachalPradesh->id, 'city_name' => 'Kullu']);
        City::create(['state_id' => $himachalPradesh->id, 'city_name' => 'Manali']);
        City::create(['state_id' => $himachalPradesh->id, 'city_name' => 'Solan']);
        City::create(['state_id' => $himachalPradesh->id, 'city_name' => 'Mandi']);
        City::create(['state_id' => $himachalPradesh->id, 'city_name' => 'Hamirpur']);
        City::create(['state_id' => $himachalPradesh->id, 'city_name' => 'Bilaspur']);
        City::create(['state_id' => $himachalPradesh->id, 'city_name' => 'Una']);
        City::create(['state_id' => $himachalPradesh->id, 'city_name' => 'Kinnaur']);
        City::create(['state_id' => $himachalPradesh->id, 'city_name' => 'Lahaul and Spiti']);

        // Create cities for Jharkhand
        $jharkhand = State::where('state_name', 'Jharkhand')->first();
        City::create(['state_id' => $jharkhand->id, 'city_name' => 'Ranchi']);
        City::create(['state_id' => $jharkhand->id, 'city_name' => 'Jamshedpur']);
        City::create(['state_id' => $jharkhand->id, 'city_name' => 'Dhanbad']);
        City::create(['state_id' => $jharkhand->id, 'city_name' => 'Bokaro']);
        City::create(['state_id' => $jharkhand->id, 'city_name' => 'Deoghar']);
        City::create(['state_id' => $jharkhand->id, 'city_name' => 'Giridih']);
        City::create(['state_id' => $jharkhand->id, 'city_name' => 'Chatra']);
        City::create(['state_id' => $jharkhand->id, 'city_name' => 'Hazaribagh']);
        City::create(['state_id' => $jharkhand->id, 'city_name' => 'Palamu']);
        City::create(['state_id' => $jharkhand->id, 'city_name' => 'Pakur']);
        City::create(['state_id' => $jharkhand->id, 'city_name' => 'Ramgarh']);
        City::create(['state_id' => $jharkhand->id, 'city_name' => 'Latehar']);
        City::create(['state_id' => $jharkhand->id, 'city_name' => 'Sahibganj']);
        City::create(['state_id' => $jharkhand->id, 'city_name' => 'Koderma']);

        // Create cities for Karnataka
        $karnataka = State::where('state_name', 'Karnataka')->first();
        City::create(['state_id' => $karnataka->id, 'city_name' => 'Bengaluru']);
        City::create(['state_id' => $karnataka->id, 'city_name' => 'Mysuru']);
        City::create(['state_id' => $karnataka->id, 'city_name' => 'Mangaluru']);
        City::create(['state_id' => $karnataka->id, 'city_name' => 'Hubballi']);
        City::create(['state_id' => $karnataka->id, 'city_name' => 'Dharwad']);
        City::create(['state_id' => $karnataka->id, 'city_name' => 'Bellary']);
        City::create(['state_id' => $karnataka->id, 'city_name' => 'Tumakuru']);
        City::create(['state_id' => $karnataka->id, 'city_name' => 'Kalaburagi']);
        City::create(['state_id' => $karnataka->id, 'city_name' => 'Chitradurga']);
        City::create(['state_id' => $karnataka->id, 'city_name' => 'Shivamogga']);
        City::create(['state_id' => $karnataka->id, 'city_name' => 'Udupi']);
        City::create(['state_id' => $karnataka->id, 'city_name' => 'Bidar']);
        City::create(['state_id' => $karnataka->id, 'city_name' => 'Hassan']);
        City::create(['state_id' => $karnataka->id, 'city_name' => 'Kolar']);
        City::create(['state_id' => $karnataka->id, 'city_name' => 'Dakshina Kannada']);

        // Create cities for Kerala
        $kerala = State::where('state_name', 'Kerala')->first();
        City::create(['state_id' => $kerala->id, 'city_name' => 'Thiruvananthapuram']);
        City::create(['state_id' => $kerala->id, 'city_name' => 'Kochi']);
        City::create(['state_id' => $kerala->id, 'city_name' => 'Kozhikode']);
        City::create(['state_id' => $kerala->id, 'city_name' => 'Kollam']);
        City::create(['state_id' => $kerala->id, 'city_name' => 'Thrissur']);
        City::create(['state_id' => $kerala->id, 'city_name' => 'Malappuram']);
        City::create(['state_id' => $kerala->id, 'city_name' => 'Palakkad']);
        City::create(['state_id' => $kerala->id, 'city_name' => 'Wayanad']);
        City::create(['state_id' => $kerala->id, 'city_name' => 'Idukki']);
        City::create(['state_id' => $kerala->id, 'city_name' => 'Kottayam']);
        City::create(['state_id' => $kerala->id, 'city_name' => 'Alappuzha']);
        City::create(['state_id' => $kerala->id, 'city_name' => 'Pathanamthitta']);
        City::create(['state_id' => $kerala->id, 'city_name' => 'Ernakulam']);
        City::create(['state_id' => $kerala->id, 'city_name' => 'Kasargod']);

        // Create cities for Madhya Pradesh
        $madhyaPradesh = State::where('state_name', 'Madhya Pradesh')->first(); 
        City::create(['state_id' => $madhyaPradesh->id, 'city_name' => 'Bhopal']);
        City::create(['state_id' => $madhyaPradesh->id, 'city_name' => 'Indore']);
        City::create(['state_id' => $madhyaPradesh->id, 'city_name' => 'Gwalior']);
        City::create(['state_id' => $madhyaPradesh->id, 'city_name' => 'Jabalpur']);
        City::create(['state_id' => $madhyaPradesh->id, 'city_name' => 'Ujjain']);
        City::create(['state_id' => $madhyaPradesh->id, 'city_name' => 'Sagar']);
        City::create(['state_id' => $madhyaPradesh->id, 'city_name' => 'Dewas']);
        City::create(['state_id' => $madhyaPradesh->id, 'city_name' => 'Ratlam']);
        City::create(['state_id' => $madhyaPradesh->id, 'city_name' => 'Khandwa']);
        City::create(['state_id' => $madhyaPradesh->id, 'city_name' => 'Mandsaur']);
        City::create(['state_id' => $madhyaPradesh->id, 'city_name' => 'Satna']);
        City::create(['state_id' => $madhyaPradesh->id, 'city_name' => 'Chhindwara']);
        City::create(['state_id' => $madhyaPradesh->id, 'city_name' => 'Burhanpur']);
        City::create(['state_id' => $madhyaPradesh->id, 'city_name' => 'Khargone']);
        City::create(['state_id' => $madhyaPradesh->id, 'city_name' => 'Sehore']);

        // Create cities for Maharashtra
        $maharashtra = State::where('state_name', 'Maharashtra')->first();
        City::create(['state_id' => $maharashtra->id, 'city_name' => 'Mumbai']);
        City::create(['state_id' => $maharashtra->id, 'city_name' => 'Pune']);
        City::create(['state_id' => $maharashtra->id, 'city_name' => 'Nagpur']);
        City::create(['state_id' => $maharashtra->id, 'city_name' => 'Thane']);
        City::create(['state_id' => $maharashtra->id, 'city_name' => 'Nashik']);
        City::create(['state_id' => $maharashtra->id, 'city_name' => 'Aurangabad']);
        City::create(['state_id' => $maharashtra->id, 'city_name' => 'Solapur']);
        City::create(['state_id' => $maharashtra->id, 'city_name' => 'Kolhapur']);
        City::create(['state_id' => $maharashtra->id, 'city_name' => 'Jalna']);
        City::create(['state_id' => $maharashtra->id, 'city_name' => 'Akola']);
        City::create(['state_id' => $maharashtra->id, 'city_name' => 'Amravati']);
        City::create(['state_id' => $maharashtra->id, 'city_name' => 'Dhule']);
        City::create(['state_id' => $maharashtra->id, 'city_name' => 'Ratnagiri']);
        City::create(['state_id' => $maharashtra->id, 'city_name' => 'Buldhana']);
        City::create(['state_id' => $maharashtra->id, 'city_name' => 'Washim']);

        // Create cities for Manipur
        $manipur = State::where('state_name', 'Manipur')->first();
        City::create(['state_id' => $manipur->id, 'city_name' => 'Imphal']);
        City::create(['state_id' => $manipur->id, 'city_name' => 'Thoubal']);
        City::create(['state_id' => $manipur->id, 'city_name' => 'Churachandpur']);
        City::create(['state_id' => $manipur->id, 'city_name' => 'Bishnupur']);
        City::create(['state_id' => $manipur->id, 'city_name' => 'Senapati']);
        City::create(['state_id' => $manipur->id, 'city_name' => 'Tamenglong']);
        City::create(['state_id' => $manipur->id, 'city_name' => 'Ukhrul']);
        City::create(['state_id' => $manipur->id, 'city_name' => 'Jiribam']);
        City::create(['state_id' => $manipur->id, 'city_name' => 'Kakching']);
        City::create(['state_id' => $manipur->id, 'city_name' => 'Noney']);
        City::create(['state_id' => $manipur->id, 'city_name' => 'Pherzawl']);
        City::create(['state_id' => $manipur->id, 'city_name' => 'Chandel']);

        // Create cities for Meghalaya
        $meghalaya = State::where('state_name', 'Meghalaya')->first();
        City::create(['state_id' => $meghalaya->id, 'city_name' => 'Shillong']);
        City::create(['state_id' => $meghalaya->id, 'city_name' => 'Tura']);
        City::create(['state_id' => $meghalaya->id, 'city_name' => 'Nongpoh']);
        City::create(['state_id' => $meghalaya->id, 'city_name' => 'Jowai']);
        City::create(['state_id' => $meghalaya->id, 'city_name' => 'Williamnagar']);
        City::create(['state_id' => $meghalaya->id, 'city_name' => 'Baghmara']);
        City::create(['state_id' => $meghalaya->id, 'city_name' => 'Mawkyrwat']);
        City::create(['state_id' => $meghalaya->id, 'city_name' => 'Nongstoin']);

        // Create cities for Mizoram
        $mizoram = State::where('state_name', 'Mizoram')->first();
        City::create(['state_id' => $mizoram->id, 'city_name' => 'Aizawl']);
        City::create(['state_id' => $mizoram->id, 'city_name' => 'Lunglei']);
        City::create(['state_id' => $mizoram->id, 'city_name' => 'Champhai']);
        City::create(['state_id' => $mizoram->id, 'city_name' => 'Serchhip']);
        City::create(['state_id' => $mizoram->id, 'city_name' => 'Lawngtlai']);
        City::create(['state_id' => $mizoram->id, 'city_name' => 'Kolasib']);
        City::create(['state_id' => $mizoram->id, 'city_name' => 'Saiha']);
        City::create(['state_id' => $mizoram->id, 'city_name' => 'Mamit']);

        // Create cities for Nagaland
        $nagaland = State::where('state_name', 'Nagaland')->first();
        City::create(['state_id' => $nagaland->id, 'city_name' => 'Kohima']);
        City::create(['state_id' => $nagaland->id, 'city_name' => 'Dimapur']);
        City::create(['state_id' => $nagaland->id, 'city_name' => 'Mokokchung']);
        City::create(['state_id' => $nagaland->id, 'city_name' => 'Tuensang']);
        City::create(['state_id' => $nagaland->id, 'city_name' => 'Mon']);
        City::create(['state_id' => $nagaland->id, 'city_name' => 'Zunheboto']);
        City::create(['state_id' => $nagaland->id, 'city_name' => 'Wokha']);
        City::create(['state_id' => $nagaland->id, 'city_name' => 'Peren']);

        // Create cities for Odisha
        $odisha = State::where('state_name', 'Odisha')->first();
        City::create(['state_id' => $odisha->id, 'city_name' => 'Bhubaneswar']);
        City::create(['state_id' => $odisha->id, 'city_name' => 'Cuttack']);
        City::create(['state_id' => $odisha->id, 'city_name' => 'Rourkela']);
        City::create(['state_id' => $odisha->id, 'city_name' => 'Berhampur']);
        City::create(['state_id' => $odisha->id, 'city_name' => 'Sambalpur']);
        City::create(['state_id' => $odisha->id, 'city_name' => 'Puri']);
        City::create(['state_id' => $odisha->id, 'city_name' => 'Balasore']);
        City::create(['state_id' => $odisha->id, 'city_name' => 'Dhenkanal']);
        City::create(['state_id' => $odisha->id, 'city_name' => 'Bhadrak']);
        City::create(['state_id' => $odisha->id, 'city_name' => 'Kendrapara']);
        City::create(['state_id' => $odisha->id, 'city_name' => 'Jagatsinghpur']);
        City::create(['state_id' => $odisha->id, 'city_name' => 'Kendall']);

        // Create cities for Punjab
        $punjab = State::where('state_name', 'Punjab')->first();
        City::create(['state_id' => $punjab->id, 'city_name' => 'Chandigarh']);
        City::create(['state_id' => $punjab->id, 'city_name' => 'Amritsar']);
        City::create(['state_id' => $punjab->id, 'city_name' => 'Ludhiana']);
        City::create(['state_id' => $punjab->id, 'city_name' => 'Jalandhar']);
        City::create(['state_id' => $punjab->id, 'city_name' => 'Patiala']);
        City::create(['state_id' => $punjab->id, 'city_name' => 'Mohali']);
        City::create(['state_id' => $punjab->id, 'city_name' => 'Bathinda']);
        City::create(['state_id' => $punjab->id, 'city_name' => 'Fatehgarh Sahib']);
        City::create(['state_id' => $punjab->id, 'city_name' => 'Faridkot']);
        City::create(['state_id' => $punjab->id, 'city_name' => 'Sangrur']);
        City::create(['state_id' => $punjab->id, 'city_name' => 'Moga']);
        City::create(['state_id' => $punjab->id, 'city_name' => 'Rupnagar']);
        City::create(['state_id' => $punjab->id, 'city_name' => 'Kapurthala']);
        City::create(['state_id' => $punjab->id, 'city_name' => 'Tarn Taran']);

        // Create cities for Rajasthan
        $rajasthan = State::where('state_name', 'Rajasthan')->first();
        City::create(['state_id' => $rajasthan->id, 'city_name' => 'Jaipur']);
        City::create(['state_id' => $rajasthan->id, 'city_name' => 'Udaipur']);
        City::create(['state_id' => $rajasthan->id, 'city_name' => 'Jodhpur']);
        City::create(['state_id' => $rajasthan->id, 'city_name' => 'Ajmer']);
        City::create(['state_id' => $rajasthan->id, 'city_name' => 'Bikaner']);
        City::create(['state_id' => $rajasthan->id, 'city_name' => 'Kota']);
        City::create(['state_id' => $rajasthan->id, 'city_name' => 'Alwar']);
        City::create(['state_id' => $rajasthan->id, 'city_name' => 'Sikar']);
        City::create(['state_id' => $rajasthan->id, 'city_name' => 'Bharatpur']);
        City::create(['state_id' => $rajasthan->id, 'city_name' => 'Dholpur']);
        City::create(['state_id' => $rajasthan->id, 'city_name' => 'Jhunjhunu']);
        City::create(['state_id' => $rajasthan->id, 'city_name' => 'Sawai Madhopur']);
        City::create(['state_id' => $rajasthan->id, 'city_name' => 'Pali']);

        // Create cities for Sikkim
        $sikkim = State::where('state_name', 'Sikkim')->first();
        City::create(['state_id' => $sikkim->id, 'city_name' => 'Gangtok']);
        City::create(['state_id' => $sikkim->id, 'city_name' => 'Namchi']);
        City::create(['state_id' => $sikkim->id, 'city_name' => 'Mangan']);
        City::create(['state_id' => $sikkim->id, 'city_name' => 'Gyalshing']);
        City::create(['state_id' => $sikkim->id, 'city_name' => 'Rangpo']);
        City::create(['state_id' => $sikkim->id, 'city_name' => 'Pakyong']);
        City::create(['state_id' => $sikkim->id, 'city_name' => 'Soreng']);

        // Create cities for Tamil Nadu
        $tamilNadu = State::where('state_name', 'Tamil Nadu')->first();
        City::create(['state_id' => $tamilNadu->id, 'city_name' => 'Chennai']);
        City::create(['state_id' => $tamilNadu->id, 'city_name' => 'Coimbatore']);
        City::create(['state_id' => $tamilNadu->id, 'city_name' => 'Madurai']);
        City::create(['state_id' => $tamilNadu->id, 'city_name' => 'Tiruchirappalli']);
        City::create(['state_id' => $tamilNadu->id, 'city_name' => 'Tirunelveli']);
        City::create(['state_id' => $tamilNadu->id, 'city_name' => 'Salem']);
        City::create(['state_id' => $tamilNadu->id, 'city_name' => 'Thanjavur']);
        City::create(['state_id' => $tamilNadu->id, 'city_name' => 'Vellore']);
        City::create(['state_id' => $tamilNadu->id, 'city_name' => 'Kanyakumari']);
        City::create(['state_id' => $tamilNadu->id, 'city_name' => 'Dindigul']);
        City::create(['state_id' => $tamilNadu->id, 'city_name' => 'Tiruvallur']);

        // Create cities for Telangana
        $telangana = State::where('state_name', 'Telangana')->first();
        City::create(['state_id' => $telangana->id, 'city_name' => 'Hyderabad']);
        City::create(['state_id' => $telangana->id, 'city_name' => 'Warangal']);
        City::create(['state_id' => $telangana->id, 'city_name' => 'Khammam']);
        City::create(['state_id' => $telangana->id, 'city_name' => 'Karimnagar']);
        City::create(['state_id' => $telangana->id, 'city_name' => 'Nalgonda']);
        City::create(['state_id' => $telangana->id, 'city_name' => 'Nizamabad']);
        City::create(['state_id' => $telangana->id, 'city_name' => 'Mahbubnagar']);

        // Create cities for Tripura
        $tripura = State::where('state_name', 'Tripura')->first();
        City::create(['state_id' => $tripura->id, 'city_name' => 'Agartala']);
        City::create(['state_id' => $tripura->id, 'city_name' => 'Tripura Sundari']);
        City::create(['state_id' => $tripura->id, 'city_name' => 'Unakoti']);
        City::create(['state_id' => $tripura->id, 'city_name' => 'Dhalai']);
        City::create(['state_id' => $tripura->id, 'city_name' => 'Sepahijala']);
        City::create(['state_id' => $tripura->id, 'city_name' => 'Khowai']);
        City::create(['state_id' => $tripura->id, 'city_name' => 'West Tripura']);
        City::create(['state_id' => $tripura->id, 'city_name' => 'South Tripura']);
        City::create(['state_id' => $tripura->id, 'city_name' => 'Gomati']);

        // Create cities for Uttarakhand
        $uttarakhand = State::where('state_name', 'Uttarakhand')->first();
        City::create(['state_id' => $uttarakhand->id, 'city_name' => 'Dehradun']);
        City::create(['state_id' => $uttarakhand->id, 'city_name' => 'Haridwar']);
        City::create(['state_id' => $uttarakhand->id, 'city_name' => 'Nainital']);
        City::create(['state_id' => $uttarakhand->id, 'city_name' => 'Rudraprayag']);
        City::create(['state_id' => $uttarakhand->id, 'city_name' => 'Pauri']);
        City::create(['state_id' => $uttarakhand->id, 'city_name' => 'Tehri']);
        City::create(['state_id' => $uttarakhand->id, 'city_name' => 'Champawat']);
        City::create(['state_id' => $uttarakhand->id, 'city_name' => 'Almora']);

        // Create cities for Uttar Pradesh
        $uttarPradesh = State::where('state_name', 'Uttar Pradesh')->first();
        City::create(['state_id' => $uttarPradesh->id, 'city_name' => 'Lucknow']);
        City::create(['state_id' => $uttarPradesh->id, 'city_name' => 'Kanpur']);
        City::create(['state_id' => $uttarPradesh->id, 'city_name' => 'Agra']);
        City::create(['state_id' => $uttarPradesh->id, 'city_name' => 'Varanasi']);
        City::create(['state_id' => $uttarPradesh->id, 'city_name' => 'Allahabad']);
        City::create(['state_id' => $uttarPradesh->id, 'city_name' => 'Ghaziabad']);
        City::create(['state_id' => $uttarPradesh->id, 'city_name' => 'Meerut']);
        City::create(['state_id' => $uttarPradesh->id, 'city_name' => 'Agra']);
        City::create(['state_id' => $uttarPradesh->id, 'city_name' => 'Bareilly']);
        City::create(['state_id' => $uttarPradesh->id, 'city_name' => 'Aligarh']);
        City::create(['state_id' => $uttarPradesh->id, 'city_name' => 'Saharanpur']);
        City::create(['state_id' => $uttarPradesh->id, 'city_name' => 'Moradabad']);

        // Create cities for West Bengal
        $westBengal = State::where('state_name', 'West Bengal')->first();
        City::create(['state_id' => $westBengal->id, 'city_name' => 'Kolkata']);
        City::create(['state_id' => $westBengal->id, 'city_name' => 'Siliguri']);
        City::create(['state_id' => $westBengal->id, 'city_name' => 'Howrah']);
        City::create(['state_id' => $westBengal->id, 'city_name' => 'Durgapur']);
        City::create(['state_id' => $westBengal->id, 'city_name' => 'Asansol']);
        City::create(['state_id' => $westBengal->id, 'city_name' => 'Bardhaman']);
        City::create(['state_id' => $westBengal->id, 'city_name' => 'Bhatpara']);
        City::create(['state_id' => $westBengal->id, 'city_name' => 'Bongaon']);
        City::create(['state_id' => $westBengal->id, 'city_name' => 'Malda']);
        City::create(['state_id' => $westBengal->id, 'city_name' => 'Murshidabad']);
        City::create(['state_id' => $westBengal->id, 'city_name' => 'North Dumdum']);
        City::create(['state_id' => $westBengal->id, 'city_name' => 'South Dumdum']);
    }
}
?>