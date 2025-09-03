<?php

namespace Database\Seeders;

use App\Models\Hospital;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HospitalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $hospitals = [
            [
                'id' => 1,
                'hospital_name' => 'RSIA BUNDA',
                'hospital_address' => 'Jl. Teuku Cik Ditiro No.28, RT.1/RW.3, Menteng, Kec. Menteng, Kota Jakarta Pusat, Daerah Khusus Ibukota Jakarta 10350',
                'email' => 'rsbunda@gmail.com',
                'hospital_phone_number' => '021-12345678',
            ],
            [
                'id' => 2,
                'hospital_name' => 'RSUD PASAR REBO',
                'hospital_address' => 'Jl. Raya Bogor Km. 26, RT.5/RW.2, Cijantung, Kec. Pasar Rebo, Kota Jakarta Timur, Daerah Khusus Ibukota Jakarta 13760',
                'email' => 'rspasarrebo@gmail.com',
                'hospital_phone_number' => '021-87654321',
            ],
            [
                'id' => 3,
                'hospital_name' => 'RSUD KEBAYORAN BARU',
                'hospital_address' => 'Jl. RS Fatmawati No.1, RT.6/RW.1, Cilandak Bar., Kec. Cilandak, Kota Jakarta Selatan, Daerah Khusus Ibukota Jakarta 12430',
                'email' => 'rskebayoranbaru@gmail.com',
                'hospital_phone_number' => '021-11223344',
            ],
        ];
        foreach ($hospitals as $hospital) {
            Hospital::updateOrCreate(
                ['id' => $hospital['id']],
                $hospital
            );
        }
    }
}
