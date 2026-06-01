<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\CsvUploadController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TranscriptController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/transcript', [TranscriptController::class, 'show'])->name('transcript.show');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return view('student.dashboard');
    })->name('dashboard');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')
    ->middleware(['auth', 'role:1'])
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
        Route::get('/upload', [CsvUploadController::class, 'index'])->name('upload.index');
        Route::post('/upload', [CsvUploadController::class, 'store'])->name('upload.store');
        Route::get('/upload/demo-csv', [CsvUploadController::class, 'downloadDemo'])->name('upload.demo');
        Route::get('/upload/students-50-csv', [CsvUploadController::class, 'downloadStudents50'])->name('upload.students50');
    });

require __DIR__.'/auth.php';
