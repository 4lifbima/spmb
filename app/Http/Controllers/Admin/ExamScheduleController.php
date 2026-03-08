<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreExamScheduleRequest;
use App\Models\AcademicYear;
use App\Models\ExamRoom;
use App\Models\ExamSchedule;
use App\Models\Wave;
use App\Support\SpmbDemo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExamScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $query = ExamSchedule::with(['academicYear', 'wave', 'room'])->latest('exam_date');

        if ($request->filled('wave_id')) {
            $query->where('wave_id', $request->integer('wave_id'));
        }

        $schedules = $query->paginate(10)->withQueryString();

        return view('admin.jadwal-ujian.index', [
            'shared' => SpmbDemo::shared(),
            'schedules' => $schedules,
            'schedule' => new ExamSchedule(),
            'waves' => Wave::orderBy('name')->get(),
            'rooms' => ExamRoom::orderBy('name')->get(),
            'academicYears' => AcademicYear::orderByDesc('name')->get(),
            'calendarEvents' => ExamSchedule::with('room')->get()->map(fn (ExamSchedule $schedule) => [
                'title' => $schedule->title . ($schedule->room ? ' - ' . $schedule->room->name : ''),
                'start' => $schedule->exam_date->format('Y-m-d') . 'T' . $schedule->start_time,
                'end' => $schedule->exam_date->format('Y-m-d') . 'T' . $schedule->end_time,
            ]),
            'pageTitle' => 'Jadwal Ujian',
            'pageDescription' => 'Kelola kalender ujian, ruang, pengawas, dan distribusi peserta tiap sesi.',
            'breadcrumbs' => ['Jadwal Ujian'],
        ]);
    }

    public function store(StoreExamScheduleRequest $request): RedirectResponse
    {
        ExamSchedule::create($request->validated());

        return redirect()->route('admin.jadwal-ujian.index')->with('status', 'Jadwal ujian berhasil ditambahkan.');
    }

    public function update(StoreExamScheduleRequest $request, ExamSchedule $jadwal_ujian): RedirectResponse
    {
        $jadwal_ujian->update($request->validated());

        return redirect()->route('admin.jadwal-ujian.index')->with('status', 'Jadwal ujian berhasil diperbarui.');
    }

    public function destroy(ExamSchedule $jadwal_ujian): RedirectResponse
    {
        $jadwal_ujian->delete();

        return redirect()->route('admin.jadwal-ujian.index')->with('status', 'Jadwal ujian berhasil dihapus.');
    }
}
