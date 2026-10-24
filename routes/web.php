<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\CategorieController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', fn () => view('home'))->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.submit');
Route::get('/reset-password/step-1', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/reset-password/step-1', [AuthController::class, 'sendPasswordResetCode'])->middleware('throttle:5,1')->name('password.email');
Route::get('/reset-password/step-2', [AuthController::class, 'showVerifyPasswordReset'])->name('password.verify');
Route::post('/reset-password/step-2', [AuthController::class, 'verifyPasswordResetCode'])->middleware('throttle:10,1')->name('password.verify.submit');
Route::get('/reset-password/step-3', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password/step-3', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1')->name('password.reset.submit');
Route::get('/verify-otp', [AuthController::class, 'showOtp'])->name('otp.show');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:10,1')->name('otp.verify');
Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->middleware('throttle:3,1')->name('otp.resend');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/categories', [CategorieController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategorieController::class, 'store'])->name('categories.store');
    Route::put('/categories/{categorie}', [CategorieController::class, 'update'])->name('categories.update');
});
