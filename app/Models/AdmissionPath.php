<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdmissionPath extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'quota',
        'passing_grade',
        'description',
        'is_active',
    ];

    protected $casts = [
        'quota' => 'integer',
        'passing_grade' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function applicants(): HasMany
    {
        return $this->hasMany(Applicant::class);
    }
}
