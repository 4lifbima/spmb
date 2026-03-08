<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\AdmissionPath;
use App\Models\ExamRoom;
use App\Models\School;
use App\Models\Wave;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::updateOrCreate(
            ['name' => '2026/2027'],
            [
                'is_active' => true,
                'start_date' => '2026-07-01',
                'end_date' => '2027-06-30',
            ]
        );

        foreach ([
            ['name' => 'Gelombang 1', 'start_date' => '2026-01-10', 'end_date' => '2026-02-10', 'announcement_date' => '2026-02-18', 're_registration_end' => '2026-02-25', 'is_active' => false],
            ['name' => 'Gelombang 2', 'start_date' => '2026-02-15', 'end_date' => '2026-03-15', 'announcement_date' => '2026-03-20', 're_registration_end' => '2026-03-28', 'is_active' => true],
            ['name' => 'Gelombang 3', 'start_date' => '2026-03-20', 'end_date' => '2026-04-20', 'announcement_date' => '2026-04-28', 're_registration_end' => '2026-05-05', 'is_active' => false],
        ] as $wave) {
            $year->waves()->updateOrCreate(['name' => $wave['name']], $wave);
        }

        foreach ([
            ['name' => 'Reguler', 'code' => 'reguler', 'quota' => 850, 'passing_grade' => 78],
            ['name' => 'Prestasi', 'code' => 'prestasi', 'quota' => 245, 'passing_grade' => 82],
            ['name' => 'Afirmasi', 'code' => 'afirmasi', 'quota' => 150, 'passing_grade' => 75],
        ] as $path) {
            AdmissionPath::updateOrCreate(['code' => $path['code']], array_merge($path, ['is_active' => true]));
        }

        foreach ([
            ['npsn' => '20202020', 'name' => 'SMPN 1 Kota', 'level' => 'SMP', 'address' => 'Jl. Merdeka No. 1', 'city' => 'Bandung', 'province' => 'Jawa Barat'],
            ['npsn' => '20202021', 'name' => 'SMPN 2 Kota', 'level' => 'SMP', 'address' => 'Jl. Ahmad Yani No. 12', 'city' => 'Bandung', 'province' => 'Jawa Barat'],
            ['npsn' => '20202022', 'name' => 'MTs Al-Hikmah', 'level' => 'MTs', 'address' => 'Jl. Pesantren No. 8', 'city' => 'Bandung', 'province' => 'Jawa Barat'],
            ['npsn' => '20202023', 'name' => 'SMP IT Nurul', 'level' => 'SMP', 'address' => 'Jl. Anggrek Raya No. 3', 'city' => 'Bandung', 'province' => 'Jawa Barat'],
            ['npsn' => '20202024', 'name' => 'SMPN 3 Kota', 'level' => 'SMP', 'address' => 'Jl. Cendana No. 9', 'city' => 'Bandung', 'province' => 'Jawa Barat'],
        ] as $school) {
            School::updateOrCreate(['npsn' => $school['npsn']], $school);
        }

        foreach ([
            ['name' => 'Lab Komputer 1', 'location' => 'Gedung Timur', 'capacity' => 40],
            ['name' => 'Lab Komputer 2', 'location' => 'Gedung Timur', 'capacity' => 40],
            ['name' => 'Aula Timur', 'location' => 'Gedung Serbaguna', 'capacity' => 120],
            ['name' => 'Ruang 204', 'location' => 'Lantai 2', 'capacity' => 32],
        ] as $room) {
            ExamRoom::updateOrCreate(['name' => $room['name']], $room);
        }
    }
}
