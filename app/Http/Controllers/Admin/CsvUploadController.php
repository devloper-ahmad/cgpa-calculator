<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UploadTranscriptCsvRequest;
use App\Services\TranscriptCsvImporter;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CsvUploadController extends Controller
{
    public function index(): View
    {
        return view('admin.upload', [
            'studentCount' => \App\Models\Student::query()->count(),
            'resultCount' => \App\Models\Result::query()->count(),
        ]);
    }

    public function store(
        UploadTranscriptCsvRequest $request,
        TranscriptCsvImporter $importer
    ): RedirectResponse {
        try {
            $stats = $importer->import($request->file('csv_file'));
        } catch (RuntimeException $exception) {
            return back()
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        return back()->with('success', sprintf(
            'Import complete: %d row(s) processed — %d student(s), %d semester(s), %d subject(s), %d result(s) saved.',
            $stats['rows'],
            $stats['students'],
            $stats['semesters'],
            $stats['subjects'],
            $stats['results'],
        ));
    }

    public function downloadDemo(): BinaryFileResponse
    {
        return $this->downloadCsvFile(
            database_path('data/demo_students_transcript.csv'),
            'demo_students_transcript.csv'
        );
    }

    public function downloadStudents50(): BinaryFileResponse
    {
        return $this->downloadCsvFile(
            database_path('data/students_50.csv'),
            'students_50.csv'
        );
    }

    private function downloadCsvFile(string $path, string $downloadName): BinaryFileResponse
    {
        abort_unless(is_readable($path), 404, 'CSV file not found.');

        return response()->download($path, $downloadName, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
