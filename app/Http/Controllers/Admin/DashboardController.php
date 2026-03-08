<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\ExamSchedule;
use App\Models\School;
use App\Models\Wave;
use App\Support\SpmbDemo;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $shared = SpmbDemo::shared();
        $latestApplicants = Applicant::with(['admissionPath', 'school'])
            ->latest()
            ->take(5)
            ->get();

        $pathDistribution = Applicant::query()
            ->join('admission_paths', 'admission_paths.id', '=', 'applicants.admission_path_id')
            ->select('admission_paths.name', DB::raw('count(*) as total'))
            ->groupBy('admission_paths.name')
            ->pluck('total', 'name');

        $schoolDistribution = School::query()
            ->withCount('applicants')
            ->orderByDesc('applicants_count')
            ->take(5)
            ->get();

        $stats = [
            ['label' => 'Total Pendaftar', 'value' => number_format(Applicant::count(), 0, ',', '.'), 'meta' => 'Seluruh pendaftar aktif', 'icon' => 'solar:users-group-rounded-bold-duotone', 'tone' => 'primary'],
            ['label' => 'Verifikasi Berkas', 'value' => number_format(Applicant::where('status_administration', 'passed')->count(), 0, ',', '.'), 'meta' => 'Lolos administrasi', 'icon' => 'solar:file-check-bold-duotone', 'tone' => 'info'],
            ['label' => 'Lolos Administrasi', 'value' => number_format(Applicant::where('status_administration', 'passed')->count(), 0, ',', '.'), 'meta' => 'Siap ikut ujian', 'icon' => 'solar:shield-check-bold-duotone', 'tone' => 'success'],
            ['label' => 'Jadwal Ujian', 'value' => number_format(ExamSchedule::count(), 0, ',', '.'), 'meta' => 'Sesi aktif tersimpan', 'icon' => 'solar:calendar-mark-bold-duotone', 'tone' => 'warning'],
            ['label' => 'Diterima', 'value' => number_format(Applicant::where('status_graduation', 'accepted')->count(), 0, ',', '.'), 'meta' => 'Status kelulusan accepted', 'icon' => 'solar:medal-star-bold-duotone', 'tone' => 'purple'],
            ['label' => 'Daftar Ulang', 'value' => number_format(Applicant::where('status_reregistration', 'completed')->count(), 0, ',', '.'), 'meta' => 'Sudah daftar ulang', 'icon' => 'solar:notebook-bookmark-bold-duotone', 'tone' => 'success'],
        ];

        return view('admin.dashboard.index', [
            'shared' => array_merge($shared, [
                'academicYear' => optional(\App\Models\AcademicYear::where('is_active', true)->first())->name ?? $shared['academicYear'],
                'activeWave' => optional(Wave::where('is_active', true)->first())->name ?? $shared['activeWave'],
            ]),
            'dashboard' => [
                'stats' => $stats,
                'registrationTrend' => [
                    'labels' => Applicant::selectRaw('DATE_FORMAT(created_at, "%d %b") as label')->groupBy('label')->orderByRaw('MIN(created_at)')->pluck('label'),
                    'values' => Applicant::selectRaw('DATE(created_at) as dt, count(*) as total')->groupBy('dt')->orderBy('dt')->pluck('total'),
                ],
                'pathDistribution' => [
                    'labels' => $pathDistribution->keys()->values(),
                    'values' => $pathDistribution->values(),
                ],
                'schoolDistribution' => [
                    'labels' => $schoolDistribution->pluck('name'),
                    'values' => $schoolDistribution->pluck('applicants_count'),
                ],
                'graduationStatus' => [
                    'labels' => ['Diterima', 'Cadangan', 'Tidak Lulus', 'Menunggu'],
                    'values' => [
                        Applicant::where('status_graduation', 'accepted')->count(),
                        Applicant::where('status_graduation', 'reserve')->count(),
                        Applicant::where('status_graduation', 'rejected')->count(),
                        Applicant::where('status_graduation', 'pending')->count(),
                    ],
                ],
                'activities' => SpmbDemo::dashboard()['activities'],
                'latestApplicants' => $latestApplicants->map(fn (Applicant $applicant) => [
                    'initials' => str($applicant->full_name)->explode(' ')->take(2)->map(fn ($part) => str($part)->substr(0, 1))->implode(''),
                    'name' => $applicant->full_name,
                    'registration_no' => $applicant->registration_no,
                    'path' => $applicant->admissionPath?->name,
                    'verification' => ucfirst($applicant->status_administration === 'passed' ? 'Lolos Verifikasi' : ($applicant->status_administration === 'failed' ? 'Tidak Lolos' : 'Menunggu')),
                ]),
                'calendarEvents' => SpmbDemo::dashboard()['calendarEvents'],
            ],
            'pageTitle' => 'Dashboard Utama',
            'pageDescription' => 'Ringkasan performa penerimaan murid baru, aktivitas panitia, dan statistik operasional.',
            'breadcrumbs' => ['Dashboard'],
        ]);
    }
}
