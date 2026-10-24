<?php

use App\Http\Controllers\Api\Auth\AuthenticationController;
use App\Http\Controllers\Api\Auth\OptController;
use App\Http\Controllers\Api\Auth\PasswordResetController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\CandidatureExpertController;
use App\Http\Controllers\DsiAwardsAnalysisController;
use App\Http\Controllers\KeynoteController;
use App\Http\Controllers\NominerController;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\ParrainageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProgrammeController;
use App\Http\Controllers\PubliciteController;
use App\Http\Controllers\SoumissionController;
use App\Http\Controllers\StatistiqueController;
use App\Http\Controllers\TestMailController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VoteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/


Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
})->middleware('api');

Route::match(['post'], '/login', [AuthenticationController::class, 'login'])->middleware('api');
Route::get('/login', function () {
    return response()->json([
        'message' => 'Méthode non autorisée. Utilisez POST pour cette route.',
        'status' => 'error',
    ], 405);
});

//Route::post('/verify-otp', OptController::class,'verifyOtp');
Route::match(['post'], '/verify-otp', [OptController::class, 'verifyOtp'])->middleware('api');
Route::post('/resend-otp', [OptController::class, 'resendOtp'])->middleware('throttle:3,1');
Route::match(['post'], '/register', [AuthenticationController::class, 'register'])->middleware('api');
Route::apiResource('categories', CategorieController::class);
Route::post('soumissions', [SoumissionController::class, 'store'])->middleware('jwt.verify');
Route::post('parrainages', [ParrainageController::class, 'store']);
Route::get('/test-mail', [TestMailController::class, 'sendTestMail']);
Route::get('getProgrammes', [ProgrammeController::class, 'getProgrammes']);


Route::post('/auth/password/forgot', [PasswordResetController::class, 'forgot'])->middleware('api');
Route::post('/auth/password/verify', [PasswordResetController::class, 'verify'])->middleware('api');
Route::post('/auth/password/reset', [PasswordResetController::class, 'reset'])->middleware('api');

Route::get('nominers-public', [NominerController::class, 'listNominersPublic']);
 Route::put('free-vote/{id}', [VoteController::class, 'freeVote']);
 Route::post('payment-vote' , [VoteController::class, 'paymentVote']);
Route::get('soumission-file-recovery/{token}', [SoumissionController::class, 'showFileRecovery'])
    ->middleware('throttle:30,1');
Route::post('soumission-file-recovery/{token}', [SoumissionController::class, 'submitFileRecovery'])
    ->middleware('throttle:10,1');

// Routes publiques pour Appel à Experts
Route::get('panels', [PanelController::class, 'index']);
Route::get('panels/{id}', [PanelController::class, 'show']);
Route::post('candidatures-experts', [CandidatureExpertController::class, 'store']);
Route::post('keynotes', [KeynoteController::class, 'store']);
Route::get('candidatures-experts', [CandidatureExpertController::class, 'index']);
Route::get('candidatures-experts/{id}', [CandidatureExpertController::class, 'show']);
Route::get('keynotes', [KeynoteController::class, 'index']);
Route::get('keynotes/{id}', [KeynoteController::class, 'show']);

 Route::get('parametre-vote', [VoteController::class, 'getParametreVote']);

 Route::get('publicites', [PubliciteController::class, 'afficherPublicite']);

Route::group(['middleware' => ['jwt.verify']], function () {
    Route::get('/user', function () {
        return auth()->user();
    });
    Route::post('assistants', [AssistantController::class, 'store']);
    Route::get('participants', [AssistantController::class, 'assistantsPublic']);
    Route::post('payments/initialize', [PaymentController::class, 'initializePayment']);

    Route::get('soumission/my', [SoumissionController::class, 'mySoumission']);
    Route::get('soumissions-incomplete', [SoumissionController::class, 'incomplete']);
    Route::get('soumissions-complete', [SoumissionController::class, 'complete']);
    Route::get('soumissions-complete/inventory', [SoumissionController::class, 'completeInventory'])
        ->middleware('is_admin');
    Route::get('soumissions-complete/{id}/file-download', [SoumissionController::class, 'downloadCompleteSubmissionFile']);
    Route::get('soumissions-complete/recovery-requests', [SoumissionController::class, 'listCompleteFileRecoveryRequests'])
        ->middleware('is_admin');
    Route::post('soumissions-complete/recovery-requests/bulk', [SoumissionController::class, 'sendBulkCompleteFileRecoveryRequests'])
        ->middleware(['is_admin', 'throttle:2,1']);
    Route::post('soumissions-complete/{id}/recovery-requests', [SoumissionController::class, 'sendCompleteFileRecoveryRequest'])
        ->middleware(['is_admin', 'throttle:30,1']);
    Route::post('soumissions-incomplete/reminder', [SoumissionController::class, 'sendCompletionReminder']);
    Route::post('soumissions-clarification', [SoumissionController::class, 'sendClarification']);
    Route::get('users-without-submission', [SoumissionController::class, 'usersWithoutSubmission']);
    Route::post('users-without-submission/reminder', [SoumissionController::class, 'sendSubmissionReminder']);

    // Routes admin - middleware is_admin désactivé temporairement
    Route::apiResource('soumissions', SoumissionController::class)->except(['store']);
    Route::apiResource('parrainages', ParrainageController::class)->except(['store']);
    Route::apiResource('users', UserController::class);
    Route::put('users-password/{id}', [UserController::class, 'updatePassword']);

    Route::put('change-statut-soumissions/{id}', [SoumissionController::class, 'updateStatutSoumission']);
    Route::put('soumissions-complete/{id}/evaluation', [SoumissionController::class, 'saveCompleteEvaluation']);
    Route::put('soumissions-complete/{id}/prescreening-evaluation', [SoumissionController::class, 'savePrescreeningEvaluation']);
    Route::put('soumissions-complete/{id}/preselection-decision', [SoumissionController::class, 'savePreselectionDecision']);
    Route::get('soumissions-preselectionnees', [SoumissionController::class, 'preselectionnees']);
    Route::get('soumissions-prescreening-panel', [SoumissionController::class, 'prescreeningPanel']);
    Route::put('soumissions-preselectionnees/{id}/evaluation', [SoumissionController::class, 'saveEvaluation']);
    Route::put('soumissions-preselectionnees/{id}/nomination-decision', [SoumissionController::class, 'saveNominationDecision']);
    Route::get('statistiques', [SoumissionController::class, 'statistiqueSoumission']);
    Route::apiResource('programmes', ProgrammeController::class);
    Route::get('programmes-afficher-sur/{id}', [ProgrammeController::class, 'afficher_sur_form_participant']);

    Route::apiResource('assistants', AssistantController::class)->except(['store']);

    Route::post('categories', [CategorieController::class, 'store']);
    Route::put('categories/{id}', [CategorieController::class, 'update']);

    Route::put('reject-participants/{id}', [AssistantController::class, 'rejectParticipant']);
    Route::put('accept-participants/{id}', [AssistantController::class, 'acceptParticipant']);
    Route::post('send-mail-participants', [AssistantController::class, 'sendMailParticipants']);

    Route::post('nominer', [NominerController::class, 'storeNominer']);
    Route::get('nominers-admin', [NominerController::class, 'listNominersAdmin']);
    Route::delete('nominer/{id}', [NominerController::class, 'deleteNominer']);

    Route::post('parametre-vote', [VoteController::class, 'storeParametreVote']);
    Route::post('publicite', [PubliciteController::class, 'store']);

    Route::get('listevote', [VoteController::class, 'getListVote']);
    Route::put('cancel-vote/{id}', [VoteController::class, 'cancelVote']);

    Route::get('statistiques-participants-data', [StatistiqueController::class, 'statistiquesParticipants']);

    // Routes admin pour Appel à Experts
    Route::post('panels', [PanelController::class, 'store']);
    Route::put('panels/{id}', [PanelController::class, 'update']);
    Route::delete('panels/{id}', [PanelController::class, 'destroy']);

    Route::put('candidatures-experts/{id}', [CandidatureExpertController::class, 'update']);
    Route::delete('candidatures-experts/{id}', [CandidatureExpertController::class, 'destroy']);
    Route::post('candidatures-experts/{id}/evaluate', [CandidatureExpertController::class, 'evaluate']);

    Route::put('keynotes/{id}', [KeynoteController::class, 'update']);
    Route::delete('keynotes/{id}', [KeynoteController::class, 'destroy']);
    Route::post('keynotes/{id}/evaluate', [KeynoteController::class, 'evaluate']);

    // Routes pour l'analyse DSI Awards
    Route::post('soumissions/{soumission}/analyze', [DsiAwardsAnalysisController::class, 'analyze']);
    Route::get('soumissions/{soumission}/analysis', [DsiAwardsAnalysisController::class, 'show']);
    Route::post('soumissions/{soumission}/reanalyze', [DsiAwardsAnalysisController::class, 'reanalyze']);
    Route::post('soumissions/analyze-all', [DsiAwardsAnalysisController::class, 'analyzeAll']);
    Route::get('dsi-awards/statistics', [DsiAwardsAnalysisController::class, 'statistics']);
    Route::get('dsi-awards/dashboard', [DsiAwardsAnalysisController::class, 'dashboard']);
});

// Route pour servir les fichiers depuis storage (sans authentification pour les images)
Route::get('/storage/{path}', function ($path) {
    $basePath = realpath(storage_path('app/public'));

    if ($basePath === false) {
        return response()->json(['error' => 'File not found'], 404);
    }

    $normalizedPath = str_replace(['\\', '/'], DIRECTORY_SEPARATOR, $path);
    $filePath = realpath($basePath . DIRECTORY_SEPARATOR . $normalizedPath);

    if ($filePath === false || !is_file($filePath)) {
        return response()->json(['error' => 'File not found'], 404);
    }

    if (!str_starts_with($filePath, $basePath . DIRECTORY_SEPARATOR)) {
        return response()->json(['error' => 'File not found'], 404);
    }

    return response()->file($filePath);
})->where('path', '.*');
