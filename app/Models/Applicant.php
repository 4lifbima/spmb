<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Applicant extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_no',
        'academic_year_id',
        'wave_id',
        'admission_path_id',
        'school_id',
        'full_name',
        'nik',
        'nisn',
        'birth_place',
        'birth_date',
        'gender',
        'religion',
        'phone',
        'email',
        'address',
        'village',
        'district',
        'city',
        'province',
        'postal_code',
        'graduation_year',
        'average_score',
        'achievement_notes',
        'status_registration',
        'status_administration',
        'status_exam',
        'status_graduation',
        'status_reregistration',
        'submitted_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'submitted_at' => 'datetime',
        'average_score' => 'decimal:2',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function wave(): BelongsTo
    {
        return $this->belongsTo(Wave::class);
    }

    public function admissionPath(): BelongsTo
    {
        return $this->belongsTo(AdmissionPath::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function parent(): HasOne
    {
        return $this->hasOne(ApplicantParent::class);
    }
}
