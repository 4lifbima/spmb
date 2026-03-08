<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreApplicantRequest;
use App\Models\AcademicYear;
use App\Models\AdmissionPath;
use App\Models\Applicant;
use App\Models\School;
use App\Models\Wave;
use App\Support\SpmbDemo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ApplicantController extends Controller
{
    public function index(Request $request): View
    {
        $query = Applicant::with(['school', 'admissionPath', 'wave']);

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('full_name', 'like', "%{$search}%")
                    ->orWhere('registration_no', 'like', "%{$search}%")
                    ->orWhere('nisn', 'like', "%{$search}%");
            });
        }

        if ($request->filled('admission_path_id')) {
            $query->where('admission_path_id', $request->integer('admission_path_id'));
        }

        if ($request->filled('school_id')) {
            $query->where('school_id', $request->integer('school_id'));
        }

        if ($request->filled('wave_id')) {
            $query->where('wave_id', $request->integer('wave_id'));
        }

        $applicants = $query->latest()->paginate(10)->withQueryString();

        return view('admin.pendaftar.index', [
            'shared' => SpmbDemo::shared(),
            'summary' => [
                ['label' => 'Pendaftar baru hari ini', 'value' => Applicant::whereDate('created_at', today())->count()],
                ['label' => 'Menunggu verifikasi', 'value' => Applicant::where('status_administration', 'pending')->count()],
                ['label' => 'Perlu revisi data', 'value' => Applicant::where('status_registration', 'rejected')->count()],
            ],
            'filters' => [
                'paths' => AdmissionPath::orderBy('name')->get(),
                'schools' => School::orderBy('name')->get(),
                'waves' => Wave::orderBy('name')->get(),
            ],
            'applicants' => $applicants,
            'pageTitle' => 'Manajemen Pendaftar',
            'pageDescription' => 'Kelola seluruh data calon murid, filter cepat, dan pantau status verifikasi maupun kelulusan.',
            'breadcrumbs' => ['Pendaftar'],
        ]);
    }

    public function create(): View
    {
        return view('admin.pendaftar.form', [
            'shared' => SpmbDemo::shared(),
            'applicant' => new Applicant(),
            'schools' => School::orderBy('name')->get(),
            'paths' => AdmissionPath::orderBy('name')->get(),
            'waves' => Wave::orderBy('name')->get(),
            'academicYears' => AcademicYear::orderByDesc('name')->get(),
            'mode' => 'create',
            'pageTitle' => 'Tambah Pendaftar Manual',
            'pageDescription' => 'Input data calon murid baru secara manual untuk kebutuhan operator atau layanan helpdesk.',
            'breadcrumbs' => ['Pendaftar', 'Tambah'],
        ]);
    }

    public function store(StoreApplicantRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $applicant = Applicant::create(array_merge(
                collect($validated)->except([
                    'father_name',
                    'father_job',
                    'mother_name',
                    'mother_job',
                    'parent_phone',
                    'parent_address',
                ])->all(),
                [
                    'registration_no' => $this->generateRegistrationNumber(),
                    'submitted_at' => now(),
                    'status_registration' => 'submitted',
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]
            ));

            $applicant->parent()->create([
                'father_name' => $validated['father_name'] ?? null,
                'father_job' => $validated['father_job'] ?? null,
                'mother_name' => $validated['mother_name'] ?? null,
                'mother_job' => $validated['mother_job'] ?? null,
                'parent_phone' => $validated['parent_phone'] ?? null,
                'parent_address' => $validated['parent_address'] ?? null,
            ]);
        });

        return redirect()->route('admin.pendaftar.index')->with('status', 'Pendaftar berhasil ditambahkan.');
    }

    public function show(Applicant $applicant): View
    {
        $applicant->load(['school', 'admissionPath', 'wave', 'academicYear', 'parent']);

        return view('admin.pendaftar.show', [
            'shared' => SpmbDemo::shared(),
            'applicant' => $applicant,
            'pageTitle' => 'Detail Pendaftar',
            'pageDescription' => 'Lihat seluruh informasi personal, pendidikan, dokumen, ujian, dan kelulusan pendaftar.',
            'breadcrumbs' => ['Pendaftar', 'Detail'],
        ]);
    }

    public function edit(Applicant $applicant): View
    {
        $applicant->load('parent');

        return view('admin.pendaftar.form', [
            'shared' => SpmbDemo::shared(),
            'applicant' => $applicant,
            'schools' => School::orderBy('name')->get(),
            'paths' => AdmissionPath::orderBy('name')->get(),
            'waves' => Wave::orderBy('name')->get(),
            'academicYears' => AcademicYear::orderByDesc('name')->get(),
            'mode' => 'edit',
            'pageTitle' => 'Edit Pendaftar',
            'pageDescription' => 'Perbarui data pendaftar, jalur seleksi, dan informasi sekolah asal.',
            'breadcrumbs' => ['Pendaftar', 'Edit'],
        ]);
    }

    public function update(StoreApplicantRequest $request, Applicant $applicant): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($applicant, $validated) {
            $applicant->update(array_merge(
                collect($validated)->except([
                    'father_name',
                    'father_job',
                    'mother_name',
                    'mother_job',
                    'parent_phone',
                    'parent_address',
                ])->all(),
                ['updated_by' => auth()->id()]
            ));

            $applicant->parent()->updateOrCreate(
                ['applicant_id' => $applicant->id],
                [
                    'father_name' => $validated['father_name'] ?? null,
                    'father_job' => $validated['father_job'] ?? null,
                    'mother_name' => $validated['mother_name'] ?? null,
                    'mother_job' => $validated['mother_job'] ?? null,
                    'parent_phone' => $validated['parent_phone'] ?? null,
                    'parent_address' => $validated['parent_address'] ?? null,
                ]
            );
        });

        return redirect()->route('admin.pendaftar.show', $applicant)->with('status', 'Data pendaftar berhasil diperbarui.');
    }

    public function destroy(Applicant $applicant): RedirectResponse
    {
        $applicant->delete();

        return redirect()->route('admin.pendaftar.index')->with('status', 'Pendaftar berhasil dihapus.');
    }

    private function generateRegistrationNumber(): string
    {
        $next = Applicant::count() + 1;

        return 'SPMB-' . now()->format('Y') . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
}
