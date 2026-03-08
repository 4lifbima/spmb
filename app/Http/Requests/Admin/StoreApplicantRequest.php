<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreApplicantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $applicant = $this->route('applicant');

        return [
            'academic_year_id' => ['required', 'exists:academic_years,id'],
            'wave_id' => ['required', 'exists:waves,id'],
            'admission_path_id' => ['required', 'exists:admission_paths,id'],
            'school_id' => ['nullable', 'exists:schools,id'],
            'full_name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'max:30', Rule::unique('applicants', 'nik')->ignore($applicant)],
            'nisn' => ['required', 'string', 'max:30', Rule::unique('applicants', 'nisn')->ignore($applicant)],
            'birth_place' => ['required', 'string', 'max:255'],
            'birth_date' => ['required', 'date'],
            'gender' => ['required', Rule::in(['L', 'P'])],
            'religion' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255', Rule::unique('applicants', 'email')->ignore($applicant)],
            'address' => ['required', 'string'],
            'city' => ['nullable', 'string', 'max:255'],
            'province' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'graduation_year' => ['nullable', 'digits:4'],
            'average_score' => ['nullable', 'numeric', 'between:0,100'],
            'achievement_notes' => ['nullable', 'string'],
            'father_name' => ['nullable', 'string', 'max:255'],
            'father_job' => ['nullable', 'string', 'max:255'],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'mother_job' => ['nullable', 'string', 'max:255'],
            'parent_phone' => ['nullable', 'string', 'max:30'],
            'parent_address' => ['nullable', 'string'],
        ];
    }
}
