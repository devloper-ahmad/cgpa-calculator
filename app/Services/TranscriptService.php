<?php

namespace App\Services;

use App\Models\Student;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class TranscriptService
{
    public function findByRegistration(string $registrationNo): ?Student
    {
        $normalized = Str::lower(trim($registrationNo));

        if ($normalized === '') {
            return null;
        }

        return Student::query()
            ->where('registration_no', $normalized)
            ->with([
                'semesters' => fn ($query) => $query->orderBy('id'),
                'semesters.results.subject',
            ])
            ->first();
    }

    /**
     * @return array{
     *     cgpa: float,
     *     cgpa_percentage: float,
     *     total_credit_hours: int,
     *     best_semester_name: ?string,
     *     best_semester_gpa: ?float,
     *     semesters: Collection<int, array{
     *         id: int,
     *         name: string,
     *         gpa: float,
     *         results: Collection<int, array{
     *             id: int,
     *             code: string,
     *             title: ?string,
     *             teacher_name: ?string,
     *             credit_hours: int,
     *             mid_marks: ?float,
     *             sessional_marks: ?float,
     *             practical_marks: ?float,
     *             final_marks: ?float,
     *             marks: int,
     *             grade: ?string,
     *             grade_points: float
     *         }>
     *     }>
     * }
     */
    public function buildTranscript(Student $student): array
    {
        $semesters = $student->semesters->map(function ($semester) {
            $results = $semester->results->map(function ($result) {
                $subject = $result->subject;

                return [
                    'id' => $result->id,
                    'code' => $subject->code,
                    'title' => $subject->title,
                    'teacher_name' => $result->teacher_name,
                    'credit_hours' => (int) $subject->credit_hours,
                    'mid_marks' => $result->mid_marks !== null ? (float) $result->mid_marks : null,
                    'sessional_marks' => $result->sessional_marks !== null ? (float) $result->sessional_marks : null,
                    'practical_marks' => $result->practical_marks !== null ? (float) $result->practical_marks : null,
                    'final_marks' => $result->final_marks !== null ? (float) $result->final_marks : null,
                    'marks' => (int) $result->marks,
                    'grade' => $result->grade,
                    'grade_points' => (float) $result->grade_points,
                ];
            });

            return [
                'id' => $semester->id,
                'name' => $semester->name,
                'gpa' => $this->semesterGpa($semester, $results),
                'results' => $results,
            ];
        });

        $allResults = $semesters->flatMap(fn (array $semester) => $semester['results']);
        $cgpa = $this->gpaFromResults($allResults);
        $bestSemester = $semesters->sortByDesc('gpa')->first();

        return [
            'cgpa' => $cgpa,
            'cgpa_percentage' => round(($cgpa / 4) * 100, 2),
            'total_credit_hours' => (int) $allResults->sum('credit_hours'),
            'best_semester_name' => $bestSemester['name'] ?? null,
            'best_semester_gpa' => $bestSemester['gpa'] ?? null,
            'semesters' => $semesters,
        ];
    }

    /**
     * @param  Collection<int, array{credit_hours: int, grade_points: float}>  $results
     */
    private function gpaFromResults(Collection $results): float
    {
        $creditHours = $results->sum('credit_hours');

        if ($creditHours <= 0) {
            return 0.0;
        }

        $qualityPoints = $results->sum('grade_points');

        return round($qualityPoints / $creditHours, 4);
    }

    /**
     * @param  Collection<int, array{credit_hours: int, grade_points: float}>  $results
     */
    private function semesterGpa($semester, Collection $results): float
    {
        if ($semester->semester_gpa !== null) {
            return round((float) $semester->semester_gpa, 4);
        }

        return $this->gpaFromResults($results);
    }
}
