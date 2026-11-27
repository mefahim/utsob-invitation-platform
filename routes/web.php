<?php

use App\Http\Controllers\Admin\RegistrationReviewController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TemplateCatalogController;
use App\Http\Controllers\TemplatePreviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes & Discovery
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

// Language switcher
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'bn'], true)) {
        session(['locale' => $locale]);
    }
    return back();
})->name('lang.switch');

// Template Discovery & Preview
Route::get('/templates', [TemplateCatalogController::class, 'index'])->name('templates.index');
Route::get('/templates/{category}', [TemplateCatalogController::class, 'index'])->name('templates.category');
Route::get('/templates/{slug}/preview', [TemplatePreviewController::class, 'show'])->name('templates.preview');

Route::view('/account-suspended', 'auth.account-suspended')->name('account.suspended');
Route::view('/account-rejected', 'auth.account-rejected')->name('account.rejected');

/*
|--------------------------------------------------------------------------
| Guest Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    // Registration with rate limiting
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])
        ->middleware('throttle:5,60');

    // Login
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:5,1');

    // Password Reset
    Route::get('/forgot-password', [PasswordResetController::class, 'createForgot'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'createReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Authenticated Account Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Account Approval Pending Screen
    Route::get('/approval-pending', function () {
        $user = auth()->user();
        if ($user && $user->isApproved()) {
            return redirect()->route('dashboard');
        }
        return view('auth.approval-pending');
    })->name('approval.pending');

    // Email Verification Routes
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware('signed')
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

/*
|--------------------------------------------------------------------------
| Approved Creator Routes (Protected by EnsureAccountApproved)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'account.approved'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/studio', function () {
        return redirect()->route('dashboard');
    })->name('studio');
});

/*
|--------------------------------------------------------------------------
| Administrator Routes (Protected by EnsureAdmin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/registrations', [RegistrationReviewController::class, 'index'])->name('registrations.index');
    Route::post('/registrations/{user}/approve', [RegistrationReviewController::class, 'approve'])->name('registrations.approve');
    Route::post('/registrations/{user}/reject', [RegistrationReviewController::class, 'reject'])->name('registrations.reject');
    Route::post('/registrations/{user}/suspend', [RegistrationReviewController::class, 'suspend'])->name('registrations.suspend');
});
