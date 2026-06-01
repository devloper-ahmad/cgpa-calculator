<?php

namespace App\Http\Controllers;

use App\Services\TranscriptService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TranscriptController extends Controller
{
    public function __construct(
        private readonly TranscriptService $transcriptService
    ) {}

    public function show(Request $request): View|RedirectResponse
    {
        $registrationNo = trim((string) $request->query('registration_no', ''));

        if ($registrationNo === '') {
            return redirect()
                ->to(route('home').'#search')
                ->with('search_error', 'Please enter your registration number.');
        }

        $student = $this->transcriptService->findByRegistration($registrationNo);

        if (! $student) {
            return view('transcript.not-found', [
                'registrationNo' => $registrationNo,
            ]);
        }

        return view('transcript.show', [
            'student' => $student,
            'transcript' => $this->transcriptService->buildTranscript($student),
            'registrationNo' => $registrationNo,
        ]);
    }
}
