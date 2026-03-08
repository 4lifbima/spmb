<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSchoolRequest;
use App\Models\School;
use App\Support\SpmbDemo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SchoolController extends Controller
{
    public function index(Request $request): View
    {
        $query = School::withCount('applicants')->orderBy('name');

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('npsn', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        $schools = $query->paginate(10)->withQueryString();
        $topSchools = School::withCount('applicants')->orderByDesc('applicants_count')->take(5)->get();

        return view('admin.sekolah.index', [
            'shared' => SpmbDemo::shared(),
            'schools' => $schools,
            'topSchools' => $topSchools,
            'school' => new School(),
            'pageTitle' => 'Data Sekolah/Asal',
            'pageDescription' => 'Kelola master sekolah asal dan lihat distribusi pendaftar berdasarkan institusi pengirim.',
            'breadcrumbs' => ['Sekolah Asal'],
        ]);
    }

    public function store(StoreSchoolRequest $request): RedirectResponse
    {
        School::create($request->validated());

        return redirect()->route('admin.sekolah.index')->with('status', 'Sekolah berhasil ditambahkan.');
    }

    public function update(StoreSchoolRequest $request, School $school): RedirectResponse
    {
        $school->update($request->validated());

        return redirect()->route('admin.sekolah.index')->with('status', 'Sekolah berhasil diperbarui.');
    }

    public function destroy(School $school): RedirectResponse
    {
        $school->delete();

        return redirect()->route('admin.sekolah.index')->with('status', 'Sekolah berhasil dihapus.');
    }
}
