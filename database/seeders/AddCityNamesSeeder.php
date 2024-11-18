<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\City;

class AddCityNamesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define cities for different state_ids
        $cities = [
            28 => ['Alluri Sitharama Raju', 'Anakapalli', 'Ananthapuramu', 'Annamayya', 'Bapatla', 'Dr. B.R. Ambedkar Konaseema', 'Kakinada', 'Nandyal', 'Ntr', 'Palnadu', 'Parvathipuram Manyam', 'Sri Potti Sriramulu Nellore', 'Sri Sathya Sai', 'Y.S.R.'],

            37 => ['Nicobars', 'North And Middle Andaman', 'South Andamans' ],
            16 => ['Anjaw', 'Dibang Valley', 'East Kameng', 'East Siang', 'Kamle', 'Kra Daadi', 'Kurung Kumey', 'Leparada', 'Lohit', 'Longding', 'Lower Dibang Valley', 'Lower Siang', 'Lower Subansiri', 'Pakke Kessang', 'Papum Pare', 'Siang', 'Tirap', 'Upper Siang', 'Upper Subansiri', 'West Kameng', 'West Siang'],
            15 => ['Bajali', 'Baksa', 'Biswanath', 'Charaideo', 'Chirang', 'Darrang', 'Dhemaji', 'Dhubri', 'Dima Hasao', 'Golaghat', 'Hailakandi', 'Kamrup', 'Kamrup Metro', 'Karbi Anglong', 'Karimganj', 'Kokrajhar', 'Lakhimpur', 'Majuli', 'Marigaon', 'Nalbari', 'Sonitpur', 'South Salmara Mancachar', 'Tamulpur', 'Tinsukia', 'Udalguri', 'West Karbi Anglong'],
            35 => ['Balod', 'Balodabazar-Bhatapara', 'Balrampur-Ramanujganj', 'Bastar', 'Bemetara', 'Bijapur', 'Dakshin Bastar Dantewada', 'Dhamtari', 'Gariyaband', 'Gaurela-Pendra-Marwahi', 'Janjgir-Champa', 'Jashpur', 'Kabeerdham', 'Khairagarh-Chhuikhadan-Gandai', 'Kondagaon', 'Korea', 'Mahasamund', 'Manendragarh-Chirmiri-Bharatpur(M C B)', 'Mohla-Manpur-Ambagarh Chouki', 'Mungeli', 'Narayanpur', 'Raigarh', 'Rajnandgaon', 'Sakti', 'Sarangarh-Bilaigarh', 'Sukma', 'Surajpur', 'Surguja', 'Uttar Bastar Kanker'],
            38 => ['Dadra And Nagar Haveli', 'Daman', 'Diu'],
            22 => ['North Goa', 'South Goa'],
            23 => ['Amreli', 'Arvalli', 'Banas Kantha', 'Botad', 'Chhotaudepur', 'Dangs', 'Devbhumi Dwarka', 'Gir Somnath', 'Kachchh', 'Kheda', 'Mahesana', 'Mahisagar', 'Morbi', 'Narmada', 'Panch Mahals', 'Patan', 'Porbandar', 'Sabar Kantha', 'Surendranagar', 'Tapi'],
            10 => ['Araria', 'Arwal', 'Banka', 'Begusarai', 'Bhagalpur', 'Bhojpur', 'Buxar', 'Gopalganj', 'Jamui', 'Jehanabad', 'Kaimur (Bhabua)', 'Khagaria', 'Lakhisarai', 'Madhepura', 'Madhubani', 'Munger', 'Nalanda', 'Nawada', 'Pashchim Champaran', 'Patna', 'Purbi Champaran', 'Purnia', 'Rohtas', 'Saharsa', 'Saran', 'Sheikhpura', 'Sheohar', 'Sitamarhi', 'Siwan', 'Supaul', 'Vaishali'],
            6 => ['Central', 'East', 'New Delhi', 'North', 'North East', 'North West', 'Shahdara', 'South', 'South East', 'South West', 'West'],
            2 => ['Chamba', 'Una', 'Kangra', 'Sirmaur'],
            1 => ['Charkhi Dadri', 'Jhajjar', 'Kaithal', 'Kurukshetra', 'Mahendragarh', 'Nuh', 'Palwal', 'Rewari'],
            11 => ['Dumka', 'East Singhbum', 'Garhwa', 'Godda', 'Gumla', 'Jamtara', 'Khunti', 'Lohardaga', 'Palamu', 'Sahebganj', 'Saraikela Kharsawan', 'Simdega', 'West Singhbhum'],
            7 => ['Anantnag', 'Bandipora', 'Baramulla', 'Budgam', 'Doda', 'Ganderbal', 'Jammu', 'Kathua', 'Kishtwar', 'Kulgam', 'Kupwara', 'Poonch', 'Pulwama', 'Rajouri', 'Ramban', 'Reasi', 'Samba', 'Shopian', 'Srinagar', 'Udhampur'],
            29 => ['Bagalkote', 'Ballari', 'Belagavi', 'Bengaluru Rural', 'Bengaluru Urban', 'Chamarajanagara', 'Chikkaballapura', 'Chikkamagaluru', 'Davangere', 'Gadag', 'Haveri', 'Kodagu', 'Koppal', 'Mandya', 'Raichur', 'Ramanagara', 'Uttara Kannada', 'Vijayanagar', 'Vijayapura', 'Yadgir'],
            34 => ['Lakshadweep District'],
            30 => ['Kannur', 'Kasaragod'],
            8 => ['Kargil', 'Leh Ladakh'],
            24 => ['Ahilyanagar', 'Beed', 'Bhandara', 'Chandrapur', 'Chhatrapati Sambhajinagar', 'Dharashiv', 'Gadchiroli', 'Gondia', 'Hingoli', 'Jalgaon', 'Latur', 'Mumbai Suburban', 'Nanded', 'Nandurbar', 'Palghar', 'Parbhani', 'Raigad', 'Sangli', 'Satara', 'Sindhudurg', 'Thane', 'Wardha', 'Yavatmal'],
            36 => ['Agar-Malwa', 'Alirajpur', 'Anuppur', 'Ashoknagar', 'Balaghat', 'Barwani', 'Betul', 'Chhatarpur', 'Damoh', 'Datia', 'Dhar', 'Dindori', 'Guna', 'Harda', 'Jhabua', 'Katni', 'East Nimar', 'West Nimar', 'MAUGANJ', 'Maihar', 'Mandla', 'Morena', 'Narmadapuram', 'Narsimhapur', 'Neemuch', 'Niwari', 'Rewa', 'Seoni', 'Pandhurna', 'Panna', 'Raisen', 'Rajgarh', 'Ratlam', 'Shahdol', 'Shajapur', 'Sheopur', 'Shivpuri', 'Sidhi', 'Singrauli', 'Tikamgarh', 'Umaria', 'Vidisha'],
            19 => ['East Garo Hills', 'East Jaintia Hills', 'East Khasi Hills', 'Eastern West Khasi Hills', 'North Garo Hills', 'Ri Bhoi', 'South Garo Hills', 'South West Garo Hills', 'South West Khasi Hills', 'West Garo Hills', 'West Jaintia Hills', 'West Khasi Hills'],
            17 => ['Chumoukedima', 'Kiphire', 'Longleng', 'Niuland', 'Noklak', 'Phek', 'Shamator', 'Tseminyu'],
            33 => ['Karaikal', 'Puducherry'],
            18 => ['Imphal East', 'Imphal West', 'Kamjong', 'Kangpokpi', 'Tengnoupal'],
            21 => ['Hnahthial', 'Saitual', 'Siaha'],
            3 => ['Barnala', 'Fazilka', 'Ferozepur', 'Gurdaspur', 'Hoshiarpur', 'Malerkotla', 'Mansa', 'Pathankot', 'S.A.S Nagar', 'Shahid Bhagat Singh Nagar', 'Sri Muktsar Sahib'],
            12 => ['Anugul', 'Balangir', 'Baleshwar', 'Bargarh', 'Bhadrak', 'Boudh', 'Deoghar', 'Gajapati', 'Ganjam', 'Jajapur', 'Jharsuguda', 'Kalahandi', 'Kandhamal', 'Kendujhar', 'Khordha', 'Koraput', 'Malkangiri', 'Mayurbhanj', 'Nabarangpur', 'Nayagarh', 'Nuapada', 'Puri', 'Rayagada', 'Sonepur', 'Sundargarh'],
            14 => ['Gangtok', 'Gyalshing', 'Mangan', 'Namchi', 'Soreng'],
            25 => ['Anupgarh', 'Balotra', 'Banswara', 'Baran', 'Barmer', 'Beawar', 'Bhilwara', 'Bundi', 'Chittorgarh', 'Churu', 'Dausa', 'Deeg', 'Didwana-Kuchaman', 'Dudu', 'Dungarpur', 'Ganganagar', 'Gangapurcity', 'Hanumangarh', 'Jaisalmer', 'Jalore', 'Karauli', 'Kekri', 'Khairthal-Tijara', 'Kotputli-Behror', 'Nagaur', 'Neem Ka Thana', 'Phalodi', 'Pratapgarh', 'Rajsamand', 'Salumbar', 'Sanchore', 'Shahpura', 'Sirohi', 'Tonk'],
            32 => ['Adilabad', 'Bhadradri Kothagudem', 'Hanumakonda', 'Jagitial', 'Jangoan', 'Jayashankar Bhupalapally', 'Jogulamba Gadwal', 'Kamareddy', 'Kumuram Bheem Asifabad', 'Mahabubabad', 'Mancherial', 'Medak', 'Medchal Malkajgiri', 'Mulugu', 'Nagarkurnool', 'Nirmal', 'Peddapalli', 'Rajanna Sircilla', 'Ranga Reddy', 'Sangareddy', 'Siddipet', 'Suryapet', 'Vikarabad', 'Wanaparthy', 'Warangal', 'Yadadri Bhuvanagiri'],
            31 => ['Ariyalur', 'Chengalpattu', 'Cuddalore', 'Dharmapuri', 'Erode', 'Kallakurichi', 'Kancheepuram', 'Kanniyakumari', 'Karur', 'Krishnagiri', 'Mayiladuthurai', 'Nagapattinam', 'Namakkal', 'Perambalur', 'Pudukkottai', 'Ramanathapuram', 'Ranipet', 'Sivaganga', 'Tenkasi', 'The Nilgiris', 'Theni', 'Thiruvallur', 'Thiruvarur', 'Thoothukkudi', 'Tiruppur', 'Tiruvannamalai', 'Viluppuram', 'Virudhunagar'],
            20 => ['North Tripura', 'Sepahijala'],
            4 => ['Bageshwar', 'Chamoli', 'Champawat', 'Pauri Garhwal', 'Pithoragarh', 'Rudra Prayag', 'Tehri Garhwal', 'Udam Singh Nagar', 'Uttar Kashi'],
            13 => ['Alipurduar', 'Bankura', 'north 24 parganas', 'Birbhum', 'paschim bardhaman', 'Cooch Behar', 'paschim medinipur', 'Dakshin Dinajpur', 'purba bardhaman', 'Darjeeling', 'purba medinipur', 'Hooghly', 'purulia', 'jalpaigiri', 'south 24 parganas', 'jhargram', 'uttar dinajpur', 'kalimpong'],
            5 => ['Ambedkar Nagar', 'Amethi', 'Amroha', 'Auraiya', 'Ayodhya', 'Azamgarh', 'Baghpat', 'Ballia', 'Bahraich', 'Balrampur', 'Banda', 'Bara Banki', 'Basti', 'Bhadohi', 'Bijnor', 'Bulandshahr', 'Chandauli', 'Chitrakoot', 'Deoria', 'Etah', 'Etawah', 'Ghazipur', 'Gonda', 'Gorakhpur', 'Hapur', 'Hardoi', 'Hathras', 'Jalaun', 'Jaunpur', 'Jhansi', 'Kannauj', 'Kanpur Dehat', 'Kanpur Nagar', 'Kasganj', 'Kaushambi', 'Kheri', 'Kushinagar', 'Lalitpur', 'Mahoba', 'Mainpuri', 'Mahrajganj', 'Mathura', 'Mau', 'Mirzapur', 'Muzaffarnagar', 'Pilibhit', 'Pratapgarh', 'Prayagraj', 'Rae Bareli', 'Rampur', 'Sambhal', 'Sant Kabir Nagar', 'Shahjahanpur', 'Shamli', 'Shrawasti', 'Siddharthnagar', 'Sitapur', 'Sonbhadra', 'Sultanpu', 'Unnao'],


            // Add more state_ids and cities as needed    
        ];

        // Loop through states and add/update cities
        foreach ($cities as $stateId => $cityList) {
            foreach ($cityList as $cityName) {
                City::updateOrCreate(
                    ['state_id' => $stateId, 'city_name' => $cityName], // Search criteria
                    ['city_name' => $cityName] // Values to update or create
                );
            }
        }

        $this->command->info('Cities have been added/updated successfully.');
    }
}
