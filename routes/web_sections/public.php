<?php

use App\Http\Controllers\Web\PublicSiteController;
use App\Http\Controllers\Web\ParticipantController;
use Illuminate\Support\Facades\Route;

Route::get('/recuperation-candidature/{token}', [ParticipantController::class, 'recoveryPage'])
    ->where('token', '[A-Za-z0-9_-]+')
    ->name('participant.recovery');

Route::middleware('auth')->group(function () {
    Route::get('/ep', [ParticipantController::class, 'dashboard'])->name('participant.dashboard');
    Route::get('/ep/participants', [ParticipantController::class, 'dashboard'])->name('participant.participants');
    Route::get('/profile', [ParticipantController::class, 'profile'])->name('participant.profile');
    Route::put('/profile', [ParticipantController::class, 'updateProfile'])->name('participant.profile.update');
    Route::get('/soumissionner', [ParticipantController::class, 'submissionForm'])->name('participant.submission.create');
    Route::post('/soumissionner', [ParticipantController::class, 'storeSubmission'])
        ->middleware('throttle:5,1')
        ->name('participant.submission.store');
    Route::get('/ma-candidature', [ParticipantController::class, 'showSubmission'])->name('participant.submission.show');
    Route::get('/modifier-candidature', [ParticipantController::class, 'editSubmissionForm'])->name('participant.submission.edit');
    Route::put('/modifier-candidature', [ParticipantController::class, 'updateSubmission'])
        ->middleware('throttle:5,1')
        ->name('participant.submission.update');
});

$publicPages = [
    'appel-experts',
    'candidature',
    'categories',
    'contact',
    'dossier-presse',
    'edition',
    'keynotes',
    'panels',
    'parrainage',
    'partenaire',
    'participer',
    'programme',
    'test',
    'vote',
];

foreach ($publicPages as $page) {
    Route::get('/' . $page, [PublicSiteController::class, 'show'])
        ->defaults('slug', $page)
        ->name('public.' . str_replace('-', '.', $page));
}

Route::post('/contact', [PublicSiteController::class, 'storeContact'])
    ->middleware('throttle:5,1')
    ->name('public.contact.submit');
Route::post('/parrainage', [PublicSiteController::class, 'storeParrainage'])
    ->middleware('throttle:5,1')
    ->name('public.parrainage.submit');
Route::post('/appel-experts', [PublicSiteController::class, 'storeExpertApplication'])
    ->middleware('throttle:5,1')
    ->name('public.experts.submit');
Route::post('/keynotes', [PublicSiteController::class, 'storeKeynote'])
    ->middleware('throttle:5,1')
    ->name('public.keynotes.submit');
Route::post('/participer', [PublicSiteController::class, 'storeParticipation'])
    ->middleware(['auth', 'throttle:5,1'])
    ->name('public.participation.submit');
