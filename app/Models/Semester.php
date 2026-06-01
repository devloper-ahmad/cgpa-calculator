<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Semester extends Model
{
    protected $fillable = [
        'student_id',
        'name',
        'semester_gpa',
    ];

    protected function casts(): array
    {
        return [
            'semester_gpa' => 'decimal:4',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(Result::class);
    }
}
