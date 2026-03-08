<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\AdmissionPath;
use App\Models\Applicant;
use App\Models\School;
use App\Models\Wave;
use Illuminate\Database\Seeder;

class ApplicantSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::where('is_active', true)->firstOrFail();
        $waves = Wave::orderBy('id')->get()->keyBy('name');
        $paths = AdmissionPath::all()->keyBy('code');
        $schools = School::orderBy('id')->get();

        $seedApplicants = [
            ['name' => 'Aisyah Putri Ramadhani', 'nik' => '3276011208090001', 'nisn' => '0098765432', 'gender' => 'P', 'path' => 'prestasi', 'school' => 0, 'status_administration' => 'passed', 'status_graduation' => 'accepted', 'score' => 89.50],
            ['name' => 'Bintang Pratama', 'nik' => '3276011208090002', 'nisn' => '0098765433', 'gender' => 'L', 'path' => 'reguler', 'school' => 1, 'status_administration' => 'pending', 'status_graduation' => 'pending', 'score' => 81.20],
            ['name' => 'Citra Maharani', 'nik' => '3276011208090003', 'nisn' => '0098765434', 'gender' => 'P', 'path' => 'afirmasi', 'school' => 2, 'status_administration' => 'passed', 'status_graduation' => 'reserve', 'score' => 84.00],
            ['name' => 'Daffa Maulana', 'nik' => '3276011208090004', 'nisn' => '0098765435', 'gender' => 'L', 'path' => 'reguler', 'school' => 3, 'status_administration' => 'failed', 'status_graduation' => 'rejected', 'score' => 72.30],
            ['name' => 'Eka Anjani', 'nik' => '3276011208090005', 'nisn' => '0098765436', 'gender' => 'P', 'path' => 'prestasi', 'school' => 4, 'status_administration' => 'passed', 'status_graduation' => 'accepted', 'score' => 91.10],
        ];

        foreach ($seedApplicants as $index => $item) {
            $applicant = Applicant::updateOrCreate(
                ['nik' => $item['nik']],
                [
                    'registration_no' => 'SPMB-2026-' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                    'academic_year_id' => $year->id,
                    'wave_id' => $waves['Gelombang 2']->id,
                    'admission_path_id' => $paths[$item['path']]->id,
                    'school_id' => $schools[$item['school']]->id ?? null,
                    'full_name' => $item['name'],
                    'nisn' => $item['nisn'],
                    'birth_place' => 'Bandung',
                    'birth_date' => now()->subYears(15)->subDays($index + 4)->toDateString(),
                    'gender' => $item['gender'],
                    'religion' => 'Islam',
                    'phone' => '0812345678' . $index,
                    'email' => 'pendaftar' . ($index + 1) . '@spmb.test',
                    'address' => 'Jl. Contoh No. ' . ($index + 1),
                    'city' => 'Bandung',
                    'province' => 'Jawa Barat',
                    'postal_code' => '40111',
                    'graduation_year' => 2026,
                    'average_score' => $item['score'],
                    'achievement_notes' => $item['path'] === 'prestasi' ? 'Prestasi akademik tingkat kota' : null,
                    'status_registration' => 'submitted',
                    'status_administration' => $item['status_administration'],
                    'status_exam' => $item['status_administration'] === 'passed' ? 'scheduled' : 'unscheduled',
                    'status_graduation' => $item['status_graduation'],
                    'status_reregistration' => $item['status_graduation'] === 'accepted' ? 'completed' : 'pending',
                    'submitted_at' => now()->subDays(10 - $index),
                ]
            );

            $applicant->parent()->updateOrCreate(
                ['applicant_id' => $applicant->id],
                [
                    'father_name' => 'Ayah ' . explode(' ', $item['name'])[0],
                    'father_job' => 'Pegawai Swasta',
                    'mother_name' => 'Ibu ' . explode(' ', $item['name'])[0],
                    'mother_job' => 'Wiraswasta',
                    'parent_phone' => '0812987654' . $index,
                    'parent_address' => 'Jl. Orang Tua No. ' . ($index + 1),
                ]
            );
        }
    }
}
