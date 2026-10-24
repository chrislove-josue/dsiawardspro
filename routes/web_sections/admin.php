<?php

use App\Http\Controllers\Web\AdminJuryController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminJuryController::class, 'adminDashboard'])->name('dashboard');
    Route::get('/soumissions-completes/synthese', [AdminJuryController::class, 'adminSynthesis'])
        ->defaults('page', 'soumissions-completes')
        ->name('submissions.synthesis');
    Route::get('/soumissions-preselectionnees/synthese', [AdminJuryController::class, 'adminSynthesis'])
        ->defaults('page', 'soumissions-preselectionnees')
        ->name('preselected.synthesis');
    Route::get('/soumission/{soumission}/synthese', [AdminJuryController::class, 'submission'])
        ->defaults('synthesis', true)
        ->name('submission.synthesis');
    Route::get('/soumission/{soumission}', [AdminJuryController::class, 'submission'])->name('submission.show');
    Route::put('/soumission/{soumission}/statut', [AdminJuryController::class, 'updateSubmissionStatus'])
        ->name('submission.status');
    Route::get('/{page}', [AdminJuryController::class, 'adminPage'])->name('page');
});

Route::middleware('auth')->prefix('jury')->name('jury.')->group(function () {
    Route::get('/', [AdminJuryController::class, 'juryDashboard'])->name('dashboard');
    Route::post('/candidatures/{candidature}/evaluation', [AdminJuryController::class, 'evaluateExpert'])
        ->name('expert.evaluate');
    Route::post('/keynotes/{keynote}/evaluation', [AdminJuryController::class, 'evaluateKeynote'])
        ->name('keynote.evaluate');
    Route::get('/{page}', [AdminJuryController::class, 'juryPage'])->name('page');
});

Route::get('/admin1/{path?}', fn (?string $path = null) => redirect('/admin' . ($path ? '/' . $path : '')))
    ->where('path', '.*')
    ->middleware('auth');
