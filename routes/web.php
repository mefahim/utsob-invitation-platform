<?php

use App\Http\Controllers\Admin\RegistrationReviewController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicEventController;
use App\Http\Controllers\Recipient\CalendarController;
use App\Http\Controllers\Recipient\GuestbookController;
use App\Http\Controllers\Recipient\RsvpController;
use App\Http\Controllers\Studio\MediaController;
use App\Http\Controllers\Studio\PublishingController;
use App\Http\Controllers\Studio\SlugCheckController;
use App\Http\Controllers\Studio\StudioController;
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

// Slug check endpoint
Route::get('/api/slugs/check', [SlugCheckController::class, 'check'])->name('api.slugs.check');
Route::get('/api/media/ambient-library', [MediaController::class, 'ambientLibrary'])->name('api.media.ambient-library');

// Template Discovery & Preview
Route::get('/templates', [TemplateCatalogController::class, 'index'])->name('templates.index');
Route::get('/templates/{category}', [TemplateCatalogController::class, 'index'])->name('templates.category');
Route::get('/templates/{slug}/preview', [TemplatePreviewController::class, 'show'])->name('templates.preview');

// Public Celebration Microsite & Recipient Interaction Routes (/e/{slug})
Route::get('/e/{slug}', [PublicEventController::class, 'show'])->name('events.public');
Route::post('/e/{slug}/rsvp', [RsvpController::class, 'store'])->middleware('throttle:10,1')->name('events.rsvp');
Route::post('/e/{slug}/guestbook', [GuestbookController::class, 'store'])->middleware('throttle:15,1')->name('events.guestbook.store');
Route::get('/e/{slug}/guestbook', [GuestbookController::class, 'index'])->name('events.guestbook.index');
Route::get('/e/{slug}/calendar.ics', [CalendarController::class, 'ics'])->name('events.calendar.ics');
Route::get('/e/{slug}/calendar/google', [CalendarController::class, 'google'])->name('events.calendar.google');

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

    // Creation Studio
    Route::get('/studio', function () {
        return redirect()->route('dashboard');
    })->name('studio');

    Route::get('/studio/create', [StudioController::class, 'create'])->name('studio.create');
    Route::get('/studio/{event:slug}', [StudioController::class, 'edit'])->name('studio.edit');
    Route::post('/studio/{event:slug}/autosave', [StudioController::class, 'autosave'])->name('studio.autosave');
    Route::get('/studio/{event:slug}/preview-frame', [StudioController::class, 'previewFrame'])->name('studio.preview-frame');

    // Media & Asset Upload Handlers
    Route::post('/studio/{event:slug}/media/upload-image', [MediaController::class, 'uploadImage'])->name('studio.media.upload-image');
    Route::post('/studio/{event:slug}/media/upload-audio', [MediaController::class, 'uploadAudio'])->name('studio.media.upload-audio');
    Route::delete('/studio/{event:slug}/media/{mediaAsset}', [MediaController::class, 'destroy'])->name('studio.media.destroy');

    // Celebration Publishing & Sharing Engine
    Route::post('/studio/{event:slug}/publish', [PublishingController::class, 'publish'])->name('studio.publish');
    Route::post('/studio/{event:slug}/unpublish', [PublishingController::class, 'unpublish'])->name('studio.unpublish');
    Route::get('/studio/{event:slug}/share-data', [PublishingController::class, 'shareData'])->name('studio.share-data');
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
