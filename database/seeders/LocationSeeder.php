<?php

namespace Database\Seeders;

use App\Models\District;
use App\Models\Division;
use App\Models\Upazila;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class LocationSeeder extends Seeder
{
    /**
     * All 8 divisions of Bangladesh with their 64 districts.
     */
    public const LOCATIONS = [
        'Barishal' => [
            'Barguna', 'Barishal', 'Bhola', 'Jhalokati', 'Patuakhali', 'Pirojpur',
        ],
        'Chattogram' => [
            'Bandarban', 'Brahmanbaria', 'Chandpur', 'Chattogram', 'Cumilla',
            'Cox\'s Bazar', 'Feni', 'Khagrachhari', 'Lakshmipur', 'Noakhali',
            'Rangamati',
        ],
        'Dhaka' => [
            'Dhaka', 'Faridpur', 'Gazipur', 'Gopalganj', 'Kishoreganj', 'Madaripur',
            'Manikganj', 'Munshiganj', 'Narayanganj', 'Narsingdi', 'Rajbari',
            'Shariatpur', 'Tangail',
        ],
        'Khulna' => [
            'Bagerhat', 'Chuadanga', 'Jashore', 'Jhenaidah', 'Khulna', 'Kushtia',
            'Magura', 'Meherpur', 'Narail', 'Satkhira',
        ],
        'Mymensingh' => [
            'Jamalpur', 'Mymensingh', 'Netrokona', 'Sherpur',
        ],
        'Rajshahi' => [
            'Bogura', 'Chapainawabganj', 'Joypurhat', 'Naogaon', 'Natore', 'Pabna',
            'Rajshahi', 'Sirajganj',
        ],
        'Rangpur' => [
            'Dinajpur', 'Gaibandha', 'Kurigram', 'Lalmonirhat', 'Nilphamari',
            'Panchagarh', 'Rangpur', 'Thakurgaon',
        ],
        'Sylhet' => [
            'Habiganj', 'Moulvibazar', 'Sunamganj', 'Sylhet',
        ],
    ];

    /**
     * Upazilas for the major districts, used to populate the dependent
     * dropdown. Districts without an explicit list fall back to the district
     * name itself so the dropdown is never empty.
     */
    public const UPAZILAS = [
        'Dhaka' => ['Dhanmondi', 'Mirpur', 'Uttara', 'Gulshan', 'Banani', 'Ramna', 'Tejgaon', 'Keraniganj', 'Savar', 'Gazipur Sadar'],
        'Chattogram' => ['Chattogram Sadar', 'Cox\'s Bazar Sadar', 'Fatikchhari', 'Anwara', 'Chakaria', 'Boalkhali'],
        'Khulna' => ['Khulna Sadar', 'Batiaghata', 'Paikgachha', 'Dumuria', 'Dhalainagar'],
        'Sylhet' => ['Sylhet Sadar', 'Gopalganj', 'Beanibazar', 'Balaganj', 'Zakiganj', 'Kanaighat'],
        'Rajshahi' => ['Rajshahi Sadar', 'Bogura Sadar', 'Pabna Sadar', 'Natore Sadar', 'Naogaon Sadar', 'Sirajganj Sadar'],
        'Rangpur' => ['Rangpur Sadar', 'Dinajpur Sadar', 'Kurigram Sadar', 'Nilphamari Sadar', 'Panchagarh Sadar', 'Thakurgaon Sadar'],
        'Mymensingh' => ['Mymensingh Sadar', 'Jamalpur Sadar', 'Sherpur Sadar', 'Netrokona Sadar'],
        'Comilla' => ['Cumilla Sadar', 'Barura', 'Brahmanpara', 'Chandina', 'Daudkandi', 'Devidara', 'Homna', 'Laksham', 'Manikarchar', 'Muradnagar'],
        'Chandpur' => ['Chandpur Sadar', 'Baharail', 'Hajiganj', 'Kaliaha', 'Matlab', 'Tarpash', 'Sarkail'],
        'Gazipur' => ['Gazipur Sadar', 'Kapasia', 'Tongi', 'Sreepur', 'Kaliakoir', 'Kaliganj'],
        'Narayanganj' => ['Narayanganj Sadar', 'Rupganj', 'Araihazar', 'Bandar', 'Siddhirganj', 'Belabo'],
        'Faridpur' => ['Faridpur Sadar', 'Alfadanga', 'Boalmari', 'Chalan', 'Madhabpur', 'Nagarkanda', 'Sadarpur'],
        'Tangail' => ['Tangail Sadar', 'Bhuapur', 'Delduar', 'Ghatai', 'Kalihati', 'Karatenga', 'Nizami'],
        'Kushtia' => ['Kushtia Sadar', 'Bheramara', 'Chikhal', 'Daulatpur', 'Khoksha', 'Mirpur'],
        'Jashore' => ['Jashore Sadar', 'Abhaynagar', 'Benapole', 'Chaugachha', 'Godkhali', 'Kachharia'],
        'Barishal' => ['Barishal Sadar', 'Bakerganj', 'Belkathi', 'Gawnagar', 'Mehendiganj', 'Mollhat'],
        'Cox\'s Bazar' => ['Cox\'s Bazar Sadar', 'Chakaria', 'Ramu', 'Ukhia', 'Peoa'],
        'Bogura' => ['Bogura Sadar', 'Dupchania', 'Kaharole', 'Nawabganj', 'Sherpur', 'Shibganj'],
        'Jhalokati' => ['Jhalokati Sadar', 'Kanthal', 'Nalhati', 'Rajapukur'],
        'Pirojpur' => ['Pirojpur Sadar', 'Bhandaria', 'Induri', 'Kawkhali', 'Matarbaria'],
        'Patuakhali' => ['Patuakhali Sadar', 'Bauphal', 'Dumuria', 'Galachipa', 'Rangabali'],
        'Bhola' => ['Bhola Sadar', 'Bashkail', 'Char Fasson', 'Daulatkhan', 'Ezhata', 'Lalmai'],
        'Barguna' => ['Barguna Sadar', 'Amtali', 'Baniachong', 'Betarbari', 'Pathorghata', 'Taltali'],
        'Brahmanbaria' => ['Brahmanbaria Sadar', 'Akhaura', 'Ashuganj', 'Banchmara', 'Nabinagar', 'Sarail'],
        'Feni' => ['Feni Sadar', 'Chhagalghat', 'Durgapur', 'Fulghat', 'Parsuram', 'Sonargaon'],
        'Lakshmipur' => ['Lakshmipur Sadar', 'Kaliganj', 'Ramganj', 'Raipura'],
        'Noakhali' => ['Noakhali Sadar', 'Bashkhail', 'Chatmohol', 'Hatia', 'Kamalganj', 'Senbagi'],
        'Rangamati' => ['Rangamati Sadar', 'Banderban', 'Kaptai', 'Naniarchar', 'Thanchi'],
        'Khagrachhari' => ['Khagrachhari Sadar', 'Dighinalai', 'Mahalchhari', 'Manikchhari', 'Panchthari'],
        'Bandarban' => ['Bandarban Sadar', 'Ali Chand', 'Belaichhari', 'Naikhongchhari', 'Rowancha', 'Ruma'],
        'Gopalganj' => ['Gopalganj Sadar', 'Gosairpur', 'Kotalipara', 'Mugnaha', 'Panpara', 'Tungipara'],
        'Kishoreganj' => ['Kishoreganj Sadar', 'Austagram', 'Bajitpur', 'Bhojpur', 'Hosainpur', 'Itna', 'Karimganj'],
        'Madaripur' => ['Madaripur Sadar', 'Ashuganj', 'Charjalal', 'Kamalnagar', 'Rajiarchar', 'Shibchar'],
        'Manikganj' => ['Manikganj Sadar', 'Daudkandi', 'Dhanbari', 'Dharail', 'Horin'],
        'Munshiganj' => ['Munshiganj Sadar', 'Gazipur', 'Lohajang', 'Munshikanda', 'Sirajdi'],
        'Narsingdi' => ['Narsingdi Sadar', 'Belabo', 'Palash', 'Raipura'],
        'Rajbari' => ['Rajbari Sadar', 'Balia', 'Boda', 'Chouki', 'Ghorashal', 'Kaliganj', 'Panchla'],
        'Shariatpur' => ['Shariatpur Sadar', 'Bhedarganj', 'Chakdaha', 'Damudya', 'Gouripur', 'Naria'],
        'Bagerhat' => ['Bagerhat Sadar', 'Betel', 'Kachua', 'Kaliganj', 'Morisagarh', 'Shyamnagar'],
        'Chuadanga' => ['Chuadanga Sadar', 'Alamdanga', 'Damurhuda', 'Jiban'],
        'Jhenaidah' => ['Jhenaidah Sadar', 'Haridanga', 'Kotobazar', 'Maheshpur', 'Shailkupa'],
        'Magura' => ['Magura Sadar', 'Allahdanga', 'Amtaila', 'Muhammadpur', 'Salbar'],
        'Meherpur' => ['Meherpur Sadar', 'Gangni', 'Mujibnagar'],
        'Narail' => ['Narail Sadar', 'Ahari', 'Kalia', 'Lohagad', 'Modonhati'],
        'Satkhira' => ['Satkhira Sadar', 'Asasuni', 'Debhata', 'Kaliganj', 'Kashimpur', 'Tala'],
        'Jamalpur' => ['Jamalpur Sadar', 'Bakhtarpur', 'Dewanganj', 'Islampur', 'Malandaha'],
        'Netrokona' => ['Netrokona Sadar', 'Atpara', 'Barhatia', 'Durgapur', 'Khaliajuri', 'Kendua'],
        'Sherpur' => ['Sherpur Sadar', 'Jhenaidah', 'Nakla', 'Nalitabari', 'Phulbari'],
        'Chapainawabganj' => ['Chapainawabganj Sadar', 'Bholahat', 'Gomastapur', 'Nachol', 'Shibganj'],
        'Joypurhat' => ['Joypurhat Sadar', 'Akbarpur', 'Kalai', 'Khetibari', 'Panchbibi'],
        'Naogaon' => ['Naogaon Sadar', 'Atrai', 'Badalgacchi', 'Mahadevganj', 'Manikganj', 'Patnaitor', 'Panshihar'],
        'Natore' => ['Natore Sadar', 'Bara', 'Gurudaspur', 'Lalpur', 'Singair'],
        'Pabna' => ['Pabna Sadar', 'Atgharia', 'Bera', 'Bhandaria', 'Chatmohar', 'Faridpur', 'Santhia'],
        'Sirajganj' => ['Sirajganj Sadar', 'Belkuthi', 'Chauhali', 'Kamrul', 'Kazipara', 'Raibari', 'Shahjadpur', 'Taherpur'],
        'Dinajpur' => ['Dinajpur Sadar', 'Biral', 'Birampur', 'Bochaganj', 'Fulbari', 'Ghorashal', 'Hajirhat', 'Kaharole'],
        'Gaibandha' => ['Gaibandha Sadar', 'Fulchhari', 'Gobindaganj', 'Palashbari', 'Sadullahpur', 'Sundarganj'],
        'Kurigram' => ['Kurigram Sadar', 'Bhuribari', 'Chilahati', 'Fulbari', 'Rajibari', 'Roumari', 'Uttara'],
        'Lalmonirhat' => ['Lalmonirhat Sadar', 'Aditmari', 'Hatibari', 'Kaliganj', 'Patgram', 'Rajarhat'],
        'Nilphamari' => ['Nilphamari Sadar', 'Domar', 'Jaldhaka', 'Kishoreganj', 'Saidpur'],
        'Panchagarh' => ['Panchagarh Sadar', 'Atapari', 'Boda', 'Dandpal', 'Debiganj'],
        'Thakurgaon' => ['Thakurgaon Sadar', 'Baliaganj', 'Harpur', 'Pirganj', 'Ranishankail'],
        'Habiganj' => ['Habiganj Sadar', 'Barlekha', 'Chunarhat', 'Kulaura', 'Mashakhali', 'Nabiganj'],
        'Moulvibazar' => ['Moulvibazar Sadar', 'Barlekha', 'Kamalganj', 'Kulaura', 'Rajnagar'],        'Sunamganj' => ['Sunamganj Sadar', 'Bishwanath', 'Chatmoul', 'Durgapur', 'Jamalpur', 'Shyamganj', 'Tahirpur'],
    ];

    public function run(): void
    {
        foreach (self::LOCATIONS as $divisionName => $districts) {
            $division = Division::updateOrCreate(
                ['slug' => static::slug($divisionName)],
                ['name' => $divisionName]
            );

            foreach ($districts as $districtName) {
                $district = District::updateOrCreate(
                    ['division_id' => $division->id, 'slug' => static::slug($districtName)],
                    ['name' => $districtName]
                );

                $upazilaNames = self::UPAZILAS[$districtName] ?? [$districtName.' Sadar'];

                foreach ($upazilaNames as $upazilaName) {
                    Upazila::updateOrCreate(
                        ['district_id' => $district->id, 'name' => $upazilaName],
                        []
                    );
                }
            }
        }
    }

    private static function slug(string $value): string
    {
        return Str::slug($value);
    }
}
