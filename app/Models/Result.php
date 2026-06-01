<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Result extends Model
{
    protected $fillable = [
        'student_id',
        'semester_id',
        'subject_id',
        'teacher_name',
        'mid_marks',
        'sessional_marks',
        'practical_marks',
        'final_marks',
        'marks',
        'grade',
        'grade_points',
    ];

    protected function casts(): array
    {
        return [
            'mid_marks' => 'decimal:2',
            'sessional_marks' => 'decimal:2',
            'practical_marks' => 'decimal:2',
            'final_marks' => 'decimal:2',
            'grade_points' => 'float',
            'marks' => 'integer',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
