<?php

use App\Http\Controllers\Web\PublicSiteController;
use Illuminate\Support\Facades\Route;

$publicPages = [
    'appel-experts',
    'candidature',
    'categories',
    'contact',
    'dossier-presse',
    'edition',
    'keynotes',
    'ma-candidature',
    'modifier-candidature',
    'panels',
    'parrainage',
    'partenaire',
    'participer',
    'programme',
    'soumissionner',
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
