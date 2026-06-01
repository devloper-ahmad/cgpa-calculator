<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $registrationNo = trim((string) $request->query('registration_no', ''));

        if ($registrationNo !== '') {
            return redirect()->route('transcript.show', [
                'registration_no' => $registrationNo,
            ]);
        }

        return view('welcome', [
            'searchError' => session('search_error'),
        ]);
    }
}
