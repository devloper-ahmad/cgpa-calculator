<?php

namespace App\Console\Commands;

use App\Services\TranscriptCsvImporter;
use Illuminate\Console\Command;
use RuntimeException;

class ImportDemoTranscriptCommand extends Command
{
    protected $signature = 'transcript:import-demo';

    protected $description = 'Import demo student transcript data from the bundled CSV file';

    public function handle(TranscriptCsvImporter $importer): int
    {
        $path = database_path('data/demo_students_transcript.csv');

        try {
            $stats = $importer->import($path);
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info(sprintf(
            'Imported %d rows: %d students, %d semesters, %d subjects, %d results.',
            $stats['rows'],
            $stats['students'],
            $stats['semesters'],
            $stats['subjects'],
            $stats['results'],
        ));

        return self::SUCCESS;
    }
}
