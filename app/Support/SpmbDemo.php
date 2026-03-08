<?php

namespace App\Support;

use App\Models\AcademicYear;
use App\Models\Wave;

class SpmbDemo
{
    public static function shared(): array
    {
        $user = auth()->user();
        $academicYear = AcademicYear::where('is_active', true)->value('name') ?? '2026/2027';
        $wave = Wave::where('is_active', true)->value('name') ?? 'Gelombang 2';

        return [
            'appName' => 'SPMB Dashboard',
            'institution' => 'Sistem Penerimaan Murid Baru',
            'academicYear' => $academicYear,
            'activeWave' => $wave,
            'notifications' => 7,
            'user' => [
                'name' => $user?->name ?? 'Admin SPMB',
                'role' => $user?->getRoleNames()->first() ?? 'Super Admin',
                'initials' => str($user?->name ?? 'Admin SPMB')->explode(' ')->take(2)->map(fn ($part) => str($part)->substr(0, 1))->implode(''),
            ],
            'waves' => ['Gelombang 1', 'Gelombang 2', 'Gelombang 3'],
            'navigation' => [
                ['label' => 'Dashboard Utama', 'route' => 'admin.dashboard', 'icon' => 'solar:home-2-bold-duotone'],
                ['label' => 'Manajemen Pendaftar', 'route' => 'admin.pendaftar.index', 'icon' => 'solar:users-group-rounded-bold-duotone'],
                ['label' => 'Verifikasi Berkas', 'route' => 'admin.verifikasi.index', 'icon' => 'solar:file-check-bold-duotone'],
                ['label' => 'Jadwal Ujian', 'route' => 'admin.jadwal-ujian.index', 'icon' => 'solar:calendar-mark-bold-duotone'],
                ['label' => 'Pengumuman Kelulusan', 'route' => 'admin.kelulusan.index', 'icon' => 'solar:graduation-hat-bold-duotone'],
                ['label' => 'Data Sekolah/Asal', 'route' => 'admin.sekolah.index', 'icon' => 'solar:buildings-3-bold-duotone'],
                ['label' => 'Laporan & Statistik', 'route' => 'admin.laporan.index', 'icon' => 'solar:chart-2-bold-duotone'],
                ['label' => 'Pengaturan', 'route' => 'admin.pengaturan.index', 'icon' => 'solar:settings-bold-duotone'],
            ],
        ];
    }

    public static function dashboard(): array
    {
        return [
            'stats' => [
                ['label' => 'Total Pendaftar', 'value' => '1.245', 'meta' => '+15% dari tahun lalu', 'icon' => 'solar:users-group-rounded-bold-duotone', 'tone' => 'primary'],
                ['label' => 'Verifikasi Berkas', 'value' => '890', 'meta' => '71% terverifikasi', 'icon' => 'solar:file-check-bold-duotone', 'tone' => 'info'],
                ['label' => 'Lolos Administrasi', 'value' => '780', 'meta' => 'Naik 8% minggu ini', 'icon' => 'solar:shield-check-bold-duotone', 'tone' => 'success'],
                ['label' => 'Jadwal Ujian', 'value' => '520', 'meta' => '3 hari, 15 ruang', 'icon' => 'solar:calendar-mark-bold-duotone', 'tone' => 'warning'],
                ['label' => 'Diterima', 'value' => '320', 'meta' => '41% dari peserta ujian', 'icon' => 'solar:medal-star-bold-duotone', 'tone' => 'purple'],
                ['label' => 'Daftar Ulang', 'value' => '280', 'meta' => '87% sudah konfirmasi', 'icon' => 'solar:notebook-bookmark-bold-duotone', 'tone' => 'success'],
            ],
            'registrationTrend' => [
                'labels' => ['1 Mar', '2 Mar', '3 Mar', '4 Mar', '5 Mar', '6 Mar', '7 Mar'],
                'values' => [95, 132, 148, 171, 166, 204, 229],
            ],
            'pathDistribution' => [
                'labels' => ['Reguler', 'Prestasi', 'Afirmasi'],
                'values' => [850, 245, 150],
            ],
            'schoolDistribution' => [
                'labels' => ['SMPN 1', 'SMPN 2', 'MTs Al-Hikmah', 'SMP IT Nurul', 'Lainnya'],
                'values' => [182, 160, 120, 88, 695],
            ],
            'graduationStatus' => [
                'labels' => ['Diterima', 'Cadangan', 'Tidak Lulus', 'Menunggu'],
                'values' => [320, 80, 120, 260],
            ],
            'activities' => [
                ['title' => 'Ananda Budi Santoso melakukan pendaftaran', 'time' => '5 menit lalu', 'tone' => 'primary'],
                ['title' => 'Berkas Siti Aminah telah diverifikasi', 'time' => '15 menit lalu', 'tone' => 'success'],
                ['title' => 'Jadwal ujian Ani Lestari diubah', 'time' => '1 jam lalu', 'tone' => 'warning'],
                ['title' => 'Pengumuman kelulusan gelombang 1 diterbitkan', 'time' => '3 jam lalu', 'tone' => 'purple'],
            ],
            'latestApplicants' => self::applicants()['applicants'],
            'calendarEvents' => [
                ['date' => '08', 'label' => 'Final verifikasi', 'tone' => 'warning'],
                ['date' => '12', 'label' => 'Ujian reguler', 'tone' => 'primary'],
                ['date' => '15', 'label' => 'Pengumuman', 'tone' => 'success'],
                ['date' => '19', 'label' => 'Batas daftar ulang', 'tone' => 'danger'],
            ],
        ];
    }

    public static function applicants(): array
    {
        return [
            'summary' => [
                ['label' => 'Pendaftar baru hari ini', 'value' => '48'],
                ['label' => 'Menunggu verifikasi', 'value' => '355'],
                ['label' => 'Perlu revisi data', 'value' => '24'],
            ],
            'filters' => [
                'paths' => ['Semua Jalur', 'Reguler', 'Prestasi', 'Afirmasi'],
                'schools' => ['Semua Sekolah', 'SMPN 1 Kota', 'SMPN 2 Kota', 'MTs Al-Hikmah', 'SMP IT Nurul'],
                'waves' => ['Semua Gelombang', 'Gelombang 1', 'Gelombang 2', 'Gelombang 3'],
            ],
            'applicants' => [
                ['registration_no' => 'SPMB-2026-0001', 'name' => 'Aisyah Putri Ramadhani', 'initials' => 'AR', 'path' => 'Prestasi', 'school' => 'SMPN 1 Kota', 'verification' => 'Lolos Verifikasi', 'graduation' => 'Diterima'],
                ['registration_no' => 'SPMB-2026-0002', 'name' => 'Bintang Pratama', 'initials' => 'BP', 'path' => 'Reguler', 'school' => 'SMPN 2 Kota', 'verification' => 'Menunggu', 'graduation' => 'Menunggu'],
                ['registration_no' => 'SPMB-2026-0003', 'name' => 'Citra Maharani', 'initials' => 'CM', 'path' => 'Afirmasi', 'school' => 'MTs Al-Hikmah', 'verification' => 'Lolos Verifikasi', 'graduation' => 'Cadangan'],
                ['registration_no' => 'SPMB-2026-0004', 'name' => 'Daffa Maulana', 'initials' => 'DM', 'path' => 'Reguler', 'school' => 'SMP IT Nurul', 'verification' => 'Tidak Lolos', 'graduation' => 'Tidak Lulus'],
                ['registration_no' => 'SPMB-2026-0005', 'name' => 'Eka Anjani', 'initials' => 'EA', 'path' => 'Prestasi', 'school' => 'SMPN 3 Kota', 'verification' => 'Lolos Verifikasi', 'graduation' => 'Diterima'],
            ],
            'detail' => [
                'registration_no' => 'SPMB-2026-0001',
                'name' => 'Aisyah Putri Ramadhani',
                'initials' => 'AR',
                'status' => 'Diterima',
                'personal' => [
                    'NIK' => '3276011208090001',
                    'NISN' => '0098765432',
                    'Tempat, Tanggal Lahir' => 'Bandung, 12 Agustus 2009',
                    'Jenis Kelamin' => 'Perempuan',
                    'Agama' => 'Islam',
                    'Telepon' => '0812-3456-7890',
                    'Email' => 'aisyah@example.test',
                    'Alamat' => 'Jl. Melati No. 18, Bandung',
                ],
                'education' => [
                    'Asal Sekolah' => 'SMPN 1 Kota',
                    'NPSN' => '20202020',
                    'Tahun Lulus' => '2026',
                    'Nilai Rata-rata' => '89.50',
                    'Prestasi' => 'Juara 1 Olimpiade Matematika Kota',
                ],
                'documents' => [
                    ['name' => 'Pas Foto 3x4', 'status' => 'Diterima', 'note' => 'Sesuai ketentuan'],
                    ['name' => 'Kartu Keluarga', 'status' => 'Diterima', 'note' => 'Dokumen jelas'],
                    ['name' => 'Akta Kelahiran', 'status' => 'Menunggu', 'note' => 'Belum diverifikasi'],
                    ['name' => 'Sertifikat Prestasi', 'status' => 'Diterima', 'note' => 'Valid'],
                ],
                'exam' => [
                    'Tanggal' => '12 Maret 2026',
                    'Waktu' => '08:00 - 10:00',
                    'Ruang' => 'Lab Komputer 2',
                    'Status Kehadiran' => 'Terjadwal',
                    'Nilai Ujian' => '91.25',
                ],
                'graduation' => [
                    'Status Kelulusan' => 'Diterima',
                    'Tanggal Pengumuman' => '15 Maret 2026',
                    'Status Daftar Ulang' => 'Sudah daftar ulang',
                    'Pembayaran' => 'Lunas',
                ],
            ],
        ];
    }

    public static function verification(): array
    {
        return [
            'queueStats' => [
                ['label' => 'Sudah diverifikasi', 'value' => '780', 'tone' => 'success'],
                ['label' => 'Menunggu', 'value' => '355', 'tone' => 'warning'],
                ['label' => 'Ditolak', 'value' => '110', 'tone' => 'danger'],
            ],
            'progress' => 71,
            'averageTime' => '4m 12s',
            'queue' => [
                ['name' => 'Bintang Pratama', 'path' => 'Reguler', 'status' => 'Menunggu'],
                ['name' => 'Citra Maharani', 'path' => 'Afirmasi', 'status' => 'Sedang diverifikasi'],
                ['name' => 'Fahri Akbar', 'path' => 'Prestasi', 'status' => 'Menunggu'],
                ['name' => 'Gita Lestari', 'path' => 'Reguler', 'status' => 'Selesai'],
            ],
            'documents' => [
                ['title' => 'Pas Foto', 'status' => 'accepted'],
                ['title' => 'Ijazah / SKL', 'status' => 'accepted'],
                ['title' => 'Kartu Keluarga', 'status' => 'pending'],
                ['title' => 'Akta Kelahiran', 'status' => 'rejected'],
            ],
        ];
    }

    public static function examSchedules(): array
    {
        return [
            'events' => [
                ['title' => 'Ujian Gel. 2 - Reguler', 'start' => '2026-03-12T08:00:00', 'end' => '2026-03-12T10:00:00'],
                ['title' => 'Ujian Gel. 2 - Prestasi', 'start' => '2026-03-13T08:00:00', 'end' => '2026-03-13T10:30:00'],
                ['title' => 'Ujian Gel. 2 - Afirmasi', 'start' => '2026-03-14T09:00:00', 'end' => '2026-03-14T11:00:00'],
            ],
            'schedules' => [
                ['date' => '12 Mar 2026', 'time' => '08:00 - 10:00', 'room' => 'Lab Komputer 2', 'supervisor' => 'Ibu Nita', 'participants' => 120, 'status' => 'Published'],
                ['date' => '13 Mar 2026', 'time' => '08:00 - 10:30', 'room' => 'Aula Timur', 'supervisor' => 'Pak Hendra', 'participants' => 85, 'status' => 'Published'],
                ['date' => '14 Mar 2026', 'time' => '09:00 - 11:00', 'room' => 'Ruang 204', 'supervisor' => 'Ibu Sari', 'participants' => 60, 'status' => 'Draft'],
            ],
        ];
    }

    public static function graduation(): array
    {
        return [
            'summary' => [
                ['label' => 'Diterima', 'value' => '320', 'tone' => 'success'],
                ['label' => 'Cadangan', 'value' => '80', 'tone' => 'purple'],
                ['label' => 'Tidak Lulus', 'value' => '120', 'tone' => 'danger'],
                ['label' => 'Belum diumumkan', 'value' => '260', 'tone' => 'warning'],
            ],
            'results' => [
                ['registration_no' => 'SPMB-2026-0001', 'name' => 'Aisyah Putri Ramadhani', 'path' => 'Prestasi', 'exam_score' => '91.25', 'average_score' => '89.50', 'status' => 'Diterima'],
                ['registration_no' => 'SPMB-2026-0003', 'name' => 'Citra Maharani', 'path' => 'Afirmasi', 'exam_score' => '84.00', 'average_score' => '87.25', 'status' => 'Cadangan'],
                ['registration_no' => 'SPMB-2026-0004', 'name' => 'Daffa Maulana', 'path' => 'Reguler', 'exam_score' => '65.20', 'average_score' => '74.80', 'status' => 'Tidak Lulus'],
                ['registration_no' => 'SPMB-2026-0006', 'name' => 'Farah Nabila', 'path' => 'Reguler', 'exam_score' => '0.00', 'average_score' => '88.10', 'status' => 'Menunggu'],
            ],
        ];
    }

    public static function schools(): array
    {
        return [
            'topSchools' => [
                'labels' => ['SMPN 1 Kota', 'SMPN 2 Kota', 'MTs Al-Hikmah', 'SMP IT Nurul', 'SMPN 3 Kota'],
                'values' => [182, 160, 120, 88, 72],
            ],
            'schools' => [
                ['npsn' => '20202020', 'name' => 'SMPN 1 Kota', 'address' => 'Jl. Merdeka No. 1', 'city' => 'Bandung', 'applicants' => 182],
                ['npsn' => '20202021', 'name' => 'SMPN 2 Kota', 'address' => 'Jl. Ahmad Yani No. 12', 'city' => 'Bandung', 'applicants' => 160],
                ['npsn' => '20202022', 'name' => 'MTs Al-Hikmah', 'address' => 'Jl. Pesantren No. 8', 'city' => 'Bandung', 'applicants' => 120],
                ['npsn' => '20202023', 'name' => 'SMP IT Nurul', 'address' => 'Jl. Anggrek Raya No. 3', 'city' => 'Bandung', 'applicants' => 88],
            ],
        ];
    }

    public static function reports(): array
    {
        return [
            'tabs' => ['Pendaftaran', 'Verifikasi', 'Ujian', 'Kelulusan', 'Demografi'],
            'reportStats' => [
                ['label' => 'Export PDF', 'value' => '18 laporan'],
                ['label' => 'Export Excel', 'value' => '24 file'],
                ['label' => 'Operator aktif', 'value' => '12 orang'],
            ],
            'trend' => [
                'labels' => ['Gel. 1', 'Gel. 2', 'Gel. 3'],
                'values' => [420, 510, 315],
            ],
        ];
    }

    public static function settings(): array
    {
        return [
            'general' => [
                'Nama Institusi' => 'SMA Negeri Contoh 1',
                'Tahun Ajaran Aktif' => '2026/2027',
                'Gelombang Aktif' => 'Gelombang 2',
                'Passing Grade Reguler' => '78',
            ],
            'users' => [
                ['name' => 'Admin SPMB', 'email' => 'admin@spmb.test', 'role' => 'Super Admin'],
                ['name' => 'Rina Verifikator', 'email' => 'verifikasi@spmb.test', 'role' => 'Operator Verifikasi'],
                ['name' => 'Deni Ujian', 'email' => 'ujian@spmb.test', 'role' => 'Operator Ujian'],
            ],
            'logs' => [
                ['time' => '08 Mar 2026 16:25', 'event' => 'Admin memperbarui passing grade'],
                ['time' => '08 Mar 2026 15:14', 'event' => 'Operator mempublikasikan jadwal ujian'],
                ['time' => '08 Mar 2026 14:40', 'event' => 'Verifikator menyetujui 32 dokumen'],
            ],
        ];
    }
}
