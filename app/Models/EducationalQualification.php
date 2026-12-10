<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EducationalQualification extends Model
{
    use HasFactory;

    protected $fillable = ['degree', 'field_of_study', 'institution', 'completion_year', 'sort_order'];

    public function facultyProfile(): BelongsTo
    {
        return $this->belongsTo(FacultyProfile::class);
    }
}
