<?php

namespace App\Services;

use App\Models\Result;
use App\Models\Semester;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class TranscriptCsvImporter
{
    /** @var array<string, string> */
    private const HEADER_ALIASES = [
        'registration_no' => 'registration_no',
        'registration_number' => 'registration_no',
        'reg_no' => 'registration_no',
        'student_name' => 'student_name',
        'name' => 'student_name',
        'semester_name' => 'semester_name',
        'semester' => 'semester_name',
        'semester_gpa' => 'semester_gpa',
        'subject_code' => 'subject_code',
        'course_code' => 'subject_code',
        'code' => 'subject_code',
        'subject_title' => 'subject_title',
        'course_title' => 'subject_title',
        'title' => 'subject_title',
        'teacher_name' => 'teacher_name',
        'teacher' => 'teacher_name',
        'credit_hours' => 'credit_hours',
        'credits' => 'credit_hours',
        'mid_marks' => 'mid_marks',
        'mid' => 'mid_marks',
        'sessional_marks' => 'sessional_marks',
        'sessional' => 'sessional_marks',
        'practical_marks' => 'practical_marks',
        'practical' => 'practical_marks',
        'final_marks' => 'final_marks',
        'final' => 'final_marks',
        'total_marks' => 'total_marks',
        'marks' => 'total_marks',
        'grade' => 'grade',
        'grade_points' => 'grade_points',
        'quality_points' => 'grade_points',
    ];

    private const REQUIRED_COLUMNS = [
        'registration_no',
        'student_name',
        'semester_name',
        'subject_code',
        'credit_hours',
        'total_marks',
        'grade_points',
    ];

    /**
     * @return array{students: int, semesters: int, subjects: int, results: int, rows: int}
     */
    public function import(UploadedFile|string $file): array
    {
        $path = $file instanceof UploadedFile ? $file->getRealPath() : $file;

        if (! $path || ! is_readable($path)) {
            throw new RuntimeException('CSV file could not be read.');
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new RuntimeException('CSV file could not be opened.');
        }

        $headerRow = fgetcsv($handle);

        if ($headerRow === false) {
            fclose($handle);
            throw new RuntimeException('CSV file is empty.');
        }

        $columnMap = $this->mapHeaders($headerRow);
        $this->assertRequiredColumns($columnMap);

        $stats = [
            'students' => 0,
            'semesters' => 0,
            'subjects' => 0,
            'results' => 0,
            'rows' => 0,
        ];

        $touchedStudents = [];
        $touchedSemesters = [];
        $touchedSubjects = [];

        DB::transaction(function () use ($handle, $columnMap, &$stats, &$touchedStudents, &$touchedSemesters, &$touchedSubjects) {
            while (($row = fgetcsv($handle)) !== false) {
                if ($this->isEmptyRow($row)) {
                    continue;
                }

                $data = $this->parseRow($row, $columnMap);
                $stats['rows']++;

                $registrationNo = Str::lower(trim($data['registration_no']));

                $student = Student::query()->updateOrCreate(
                    ['registration_no' => $registrationNo],
                    ['name' => strtoupper(trim($data['student_name']))]
                );

                if (! isset($touchedStudents[$student->id])) {
                    $touchedStudents[$student->id] = true;
                    $stats['students']++;
                }

                $semester = Semester::query()->firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'name' => trim($data['semester_name']),
                    ],
                    ['semester_gpa' => $data['semester_gpa']]
                );

                if ($data['semester_gpa'] !== null) {
                    $semester->update(['semester_gpa' => $data['semester_gpa']]);
                }

                $semesterKey = $student->id.'|'.$semester->id;
                if (! isset($touchedSemesters[$semesterKey])) {
                    $touchedSemesters[$semesterKey] = true;
                    $stats['semesters']++;
                }

                $subjectCode = Str::upper(trim($data['subject_code']));

                $subject = Subject::query()->updateOrCreate(
                    ['code' => $subjectCode],
                    [
                        'title' => $data['subject_title'],
                        'credit_hours' => (int) $data['credit_hours'],
                    ]
                );

                if (! isset($touchedSubjects[$subject->id])) {
                    $touchedSubjects[$subject->id] = true;
                    $stats['subjects']++;
                }

                Result::query()->updateOrCreate(
                    [
                        'student_id' => $student->id,
                        'semester_id' => $semester->id,
                        'subject_id' => $subject->id,
                    ],
                    [
                        'teacher_name' => $data['teacher_name'],
                        'mid_marks' => $data['mid_marks'],
                        'sessional_marks' => $data['sessional_marks'],
                        'practical_marks' => $data['practical_marks'],
                        'final_marks' => $data['final_marks'],
                        'marks' => (int) round((float) $data['total_marks']),
                        'grade' => $data['grade'],
                        'grade_points' => (float) $data['grade_points'],
                    ]
                );

                $stats['results']++;
            }
        });

        fclose($handle);

        return $stats;
    }

    /**
     * @param  array<int, string>  $headerRow
     * @return array<string, int>
     */
    private function mapHeaders(array $headerRow): array
    {
        $map = [];

        foreach ($headerRow as $index => $header) {
            $key = Str::slug(trim($header), '_');

            if (isset(self::HEADER_ALIASES[$key])) {
                $map[self::HEADER_ALIASES[$key]] = $index;
            }
        }

        return $map;
    }

    /**
     * @param  array<string, int>  $columnMap
     */
    private function assertRequiredColumns(array $columnMap): void
    {
        $missing = array_values(array_diff(self::REQUIRED_COLUMNS, array_keys($columnMap)));

        if ($missing !== []) {
            throw new RuntimeException(
                'CSV is missing required columns: '.implode(', ', $missing)
            );
        }
    }

    /**
     * @param  array<int, string|null>  $row
     * @param  array<string, int>  $columnMap
     * @return array<string, mixed>
     */
    private function parseRow(array $row, array $columnMap): array
    {
        $value = static function (string $column) use ($row, $columnMap): ?string {
            if (! isset($columnMap[$column])) {
                return null;
            }

            $raw = $row[$columnMap[$column]] ?? null;

            if ($raw === null || trim($raw) === '') {
                return null;
            }

            return trim($raw);
        };

        return [
            'registration_no' => $value('registration_no') ?? '',
            'student_name' => $value('student_name') ?? '',
            'semester_name' => $value('semester_name') ?? '',
            'semester_gpa' => $this->toNullableFloat($value('semester_gpa')),
            'subject_code' => $value('subject_code') ?? '',
            'subject_title' => $value('subject_title'),
            'teacher_name' => $value('teacher_name'),
            'credit_hours' => $value('credit_hours') ?? '0',
            'mid_marks' => $this->toNullableFloat($value('mid_marks')),
            'sessional_marks' => $this->toNullableFloat($value('sessional_marks')),
            'practical_marks' => $this->toNullableFloat($value('practical_marks')),
            'final_marks' => $this->toNullableFloat($value('final_marks')),
            'total_marks' => $value('total_marks') ?? '0',
            'grade' => $value('grade'),
            'grade_points' => $value('grade_points') ?? '0',
        ];
    }

    /**
     * @param  array<int, string|null>  $row
     */
    private function isEmptyRow(array $row): bool
    {
        foreach ($row as $cell) {
            if ($cell !== null && trim($cell) !== '') {
                return false;
            }
        }

        return true;
    }

    private function toNullableFloat(?string $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (float) $value;
    }
}
