<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class GenerateStudentsCsvCommand extends Command
{
    protected $signature = 'transcript:generate-students-csv {--count=50 : Number of students}';

    protected $description = 'Generate students_50.csv with 3–8 semesters per student and unique subjects each semester';

    public function handle(): int
    {
        $count = max(1, (int) $this->option('count'));
        $path = database_path('data/students_50.csv');

        if (! is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        $handle = fopen($path, 'w');

        if ($handle === false) {
            $this->error('Could not create CSV file.');

            return self::FAILURE;
        }

        fputcsv($handle, [
            'registration_no',
            'student_name',
            'semester_name',
            'semester_gpa',
            'subject_code',
            'subject_title',
            'teacher_name',
            'credit_hours',
            'mid_marks',
            'sessional_marks',
            'practical_marks',
            'final_marks',
            'total_marks',
            'grade',
            'grade_points',
        ]);

        $firstNames = ['MUHAMMAD', 'AHMAD', 'ALI', 'HASSAN', 'USMAN', 'BILAL', 'HAMZA', 'SAEED', 'OMAR', 'ZAIN'];
        $lastNames = ['KHAN', 'MALIK', 'RAZA', 'ALI', 'AHMED', 'HASSAN', 'IQBAL', 'BUTT', 'CHEEMA', 'SANDHU'];
        $teachers = [
            'Dr. Abid Aslam Maan',
            'Dr. Sana Ullah',
            'Dr. Ayesha Khan',
            'Dr. Imran Ali',
            'Dr. Hassan Raza',
            'Dr. Maria Siddiqui',
            'Dr. Usman Tariq',
            'Dr. Nadia Bibi',
        ];
        $deptPrefixes = ['AG', 'FE', 'FST', 'ENG', 'CH', 'MATH', 'STAT', 'CS'];
        $courseTitles = [
            'Crop Production',
            'Food Process Engineering',
            'Engineering Properties of Foods',
            'Technical Writing',
            'Organic Chemistry',
            'Applied Statistics',
            'Introduction to Computing',
            'Calculus I',
            'Soil Science',
            'Plant Pathology',
            'Food Microbiology',
            'English Composition',
        ];
        $semesterLabels = ['Spring', 'Fall', 'Winter'];
        $gpaPoints = [4.0, 3.7, 3.3, 3.0, 2.7, 2.3, 2.0, 1.7, 1.3, 1.0];
        $grades = ['A', 'A-', 'B+', 'B', 'B-', 'C+', 'C', 'C-', 'D+', 'D'];
        $totalRows = 0;

        for ($i = 1; $i <= $count; $i++) {
            $year = 2018 + ($i % 5);
            $registrationNo = sprintf('%d-ag-%d', $year, 4000 + $i);
            $studentName = $firstNames[$i % count($firstNames)].' '.$lastNames[($i * 3) % count($lastNames)];
            $semesterCount = 3 + ($i % 6);

            for ($s = 0; $s < $semesterCount; $s++) {
                $sessionYear = $year + intdiv($s, 2);
                $nextYear = $sessionYear + 1;
                $label = $semesterLabels[$s % count($semesterLabels)];
                $semesterName = "{$label} Semester {$sessionYear}-".substr((string) $nextYear, -2);
                $courseCount = 4 + ($i + $s) % 3;
                $semesterRows = [];
                $semesterQualityPoints = 0.0;
                $semesterCredits = 0;

                for ($c = 0; $c < $courseCount; $c++) {
                    $prefix = $deptPrefixes[($i + $c + $s) % count($deptPrefixes)];
                    $level = $s + 1;
                    $subjectCode = sprintf('%s-%d%02d', $prefix, $level, 10 + $c + 1);
                    $title = $courseTitles[($i + $c + $s) % count($courseTitles)];
                    $credits = [2, 3, 3, 4][($c + $s) % 4];
                    $mid = round(4 + (($i + $c) % 6) + (($s * $c) % 3) * 0.5, 1);
                    $sessional = round(2 + (($i + $s) % 5), 1);
                    $practical = ($c % 2 === 0) ? round(8 + (($i + $c) % 10), 1) : 0;
                    $final = round(10 + (($i * $c + $s) % 18), 1);
                    $total = (int) round($mid + $sessional + $practical + $final);
                    $gradeIndex = min(count($gpaPoints) - 1, max(0, intdiv(100 - $total, 8)));
                    $qualityPoints = round($gpaPoints[$gradeIndex] * $credits, 2);

                    $semesterQualityPoints += $qualityPoints;
                    $semesterCredits += $credits;

                    $semesterRows[] = [
                        $registrationNo,
                        $studentName,
                        $semesterName,
                        '',
                        $subjectCode,
                        $title,
                        $teachers[($i + $c) % count($teachers)],
                        $credits,
                        $mid,
                        $sessional,
                        $practical,
                        $final,
                        $total,
                        $grades[$gradeIndex],
                        $qualityPoints,
                    ];
                }

                $semesterGpa = $semesterCredits > 0
                    ? round($semesterQualityPoints / $semesterCredits, 4)
                    : 0;

                foreach ($semesterRows as $row) {
                    $row[3] = $semesterGpa;
                    fputcsv($handle, $row);
                    $totalRows++;
                }
            }
        }

        fclose($handle);

        $this->info("Generated {$count} students with {$totalRows} course rows.");
        $this->info("File: {$path}");

        return self::SUCCESS;
    }
}
