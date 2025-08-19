<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nis'=>'060862001','nama'=>'Aulia Putri','kelas'=>'VI-A','disiplin'=>95,'sikap'=>93,'nilai_rapor'=>92],
            ['nis'=>'060862002','nama'=>'Bima Pratama','kelas'=>'VI-A','disiplin'=>88,'sikap'=>90,'nilai_rapor'=>85],
            ['nis'=>'060862003','nama'=>'Citra Lestari','kelas'=>'VI-B','disiplin'=>72,'sikap'=>78,'nilai_rapor'=>80],
            ['nis'=>'060862004','nama'=>'Dewa Kurnia','kelas'=>'VI-B','disiplin'=>65,'sikap'=>68,'nilai_rapor'=>70],
            ['nis'=>'060862005','nama'=>'Eka Ramadhan','kelas'=>'VI-C','disiplin'=>91,'sikap'=>84,'nilai_rapor'=>90],
            ['nis'=>'060862006','nama'=>'Fajar Hidayat','kelas'=>'VI-C','disiplin'=>83,'sikap'=>81,'nilai_rapor'=>79],
        ];
        foreach ($data as $d) Student::create($d);
    }
}
