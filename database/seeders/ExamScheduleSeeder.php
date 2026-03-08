<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\ExamRoom;
use App\Models\ExamSchedule;
use App\Models\Wave;
use Illuminate\Database\Seeder;

class ExamScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $year = AcademicYear::where('is_active', true)->firstOrFail();
        $wave = Wave::where('name', 'Gelombang 2')->firstOrFail();
        $rooms = ExamRoom::orderBy('id')->get();

        $schedules = [
            ['title' => 'Ujian Gel. 2 - Reguler', 'date' => '2026-03-12', 'start' => '08:00', 'end' => '10:00', 'room' => 0, 'quota' => 120, 'status' => 'published', 'supervisor' => 'Ibu Nita'],
            ['title' => 'Ujian Gel. 2 - Prestasi', 'date' => '2026-03-13', 'start' => '08:00', 'end' => '10:30', 'room' => 2, 'quota' => 85, 'status' => 'published', 'supervisor' => 'Pak Hendra'],
            ['title' => 'Ujian Gel. 2 - Afirmasi', 'date' => '2026-03-14', 'start' => '09:00', 'end' => '11:00', 'room' => 3, 'quota' => 60, 'status' => 'draft', 'supervisor' => 'Ibu Sari'],
        ];

        foreach ($schedules as $schedule) {
            ExamSchedule::updateOrCreate(
                ['title' => $schedule['title'], 'exam_date' => $schedule['date']],
                [
                    'academic_year_id' => $year->id,
                    'wave_id' => $wave->id,
                    'exam_room_id' => $rooms[$schedule['room']]->id,
                    'title' => $schedule['title'],
                    'exam_date' => $schedule['date'],
                    'start_time' => $schedule['start'],
                    'end_time' => $schedule['end'],
                    'supervisor_name' => $schedule['supervisor'],
                    'quota' => $schedule['quota'],
                    'status' => $schedule['status'],
                ]
            );
        }
    }
}
