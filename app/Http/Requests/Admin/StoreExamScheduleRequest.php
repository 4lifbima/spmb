<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreExamScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'wave_id' => ['required', 'exists:waves,id'],
            'exam_room_id' => ['required', 'exists:exam_rooms,id'],
            'title' => ['required', 'string', 'max:255'],
            'exam_date' => ['required', 'date'],
            'start_time' => ['required'],
            'end_time' => ['required'],
            'supervisor_name' => ['nullable', 'string', 'max:255'],
            'quota' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:draft,published,finished,canceled'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
