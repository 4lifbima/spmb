<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicantParent extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant_id',
        'father_name',
        'father_job',
        'mother_name',
        'mother_job',
        'guardian_name',
        'guardian_job',
        'parent_phone',
        'parent_address',
        'monthly_income',
    ];

    protected $casts = [
        'monthly_income' => 'decimal:2',
    ];

    public function applicant(): BelongsTo
    {
        return $this->belongsTo(Applicant::class);
    }
}
