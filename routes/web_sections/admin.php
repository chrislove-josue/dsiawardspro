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
    Route::post('/soumission/{soumission}/analyze', [AdminJuryController::class, 'analyzeSubmission'])
        ->name('submission.analyze');
    Route::put('/soumission/{soumission}/prescreening', [AdminJuryController::class, 'saveSubmissionPrescreening'])
        ->name('submission.prescreening');
    Route::get('/soumission/{soumission}/files/{fileIndex}', [AdminJuryController::class, 'submissionFile'])
        ->whereNumber('fileIndex')
        ->name('submission.files.show');
    Route::get('/soumission/{soumission}/photo', [AdminJuryController::class, 'submissionPhoto'])
        ->name('submission.photo.show');
    Route::post('/soumission/{soumission}/recovery', [AdminJuryController::class, 'sendFileRecoveryRequest'])
        ->name('submission.recovery');
    Route::put('/soumission/{soumission}/statut', [AdminJuryController::class, 'updateSubmissionStatus'])
        ->name('submission.status');
    Route::post('/membres', [AdminJuryController::class, 'storeAdminUser'])->name('members.store');
    Route::put('/membres/{user}', [AdminJuryController::class, 'updateAdminUser'])->name('members.update');
    Route::post('/programme', [AdminJuryController::class, 'storeProgramme'])->name('programmes.store');
    Route::put('/programme/{programme}', [AdminJuryController::class, 'updateProgramme'])->name('programmes.update');
    Route::post('/nominer', [AdminJuryController::class, 'storeNominee'])->name('nominees.store');
    Route::delete('/nominer/{nominee}', [AdminJuryController::class, 'deleteNominee'])->name('nominees.delete');
    Route::post('/parametre', [AdminJuryController::class, 'saveVoteSettings'])->name('vote-settings.update');
    Route::post('/participants/{assistant}/decision', [AdminJuryController::class, 'decideParticipant'])
        ->name('participants.decide');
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
