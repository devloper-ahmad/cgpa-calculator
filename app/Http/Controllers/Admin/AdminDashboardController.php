<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Result;
use App\Models\Semester;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'studentCount' => Student::query()->count(),
            'semesterCount' => Semester::query()->count(),
            'subjectCount' => Subject::query()->count(),
            'resultCount' => Result::query()->count(),
        ]);
    }
}
