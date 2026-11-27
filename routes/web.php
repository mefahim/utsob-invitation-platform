<?php

use App\Http\Controllers\Admin\AdminAuditLogController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminEventModerationController;
use App\Http\Controllers\Admin\AdminMfaController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminTemplateController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\RegistrationReviewController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicEventController;
use App\Http\Controllers\Recipient\CalendarController;
use App\Http\Controllers\Recipient\GuestbookController;
use App\Http\Controllers\Recipient\RsvpController;
use App\Http\Controllers\Studio\HostRsvpController;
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
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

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

    // Host RSVP Analytics & CSV Export
    Route::get('/studio/{event:slug}/rsvps', [HostRsvpController::class, 'index'])->name('studio.rsvps.index');
    Route::get('/studio/{event:slug}/rsvps/export', [HostRsvpController::class, 'exportCsv'])->name('studio.rsvps.export');
});

/*
|--------------------------------------------------------------------------
| Administrator Routes (Protected by EnsureAdmin and EnsureAdminMfa)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // TOTP Multi-Factor Authentication Challenge & Lock
    Route::get('/mfa', [AdminMfaController::class, 'show'])->name('mfa');
    Route::post('/mfa', [AdminMfaController::class, 'verify'])->middleware('throttle:5,1')->name('mfa.verify');
    Route::post('/mfa/lock', [AdminMfaController::class, 'lock'])->name('mfa.lock');

    // MFA-Protected Governance Control Plane
    Route::middleware('admin.mfa')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Registration Review Queue
        Route::get('/registrations', [RegistrationReviewController::class, 'index'])->name('registrations.index');
        Route::post('/registrations/{user}/approve', [RegistrationReviewController::class, 'approve'])->name('registrations.approve');
        Route::post('/registrations/{user}/reject', [RegistrationReviewController::class, 'reject'])->name('registrations.reject');
        Route::post('/registrations/{user}/suspend', [RegistrationReviewController::class, 'suspend'])->name('registrations.suspend');

        // User Management Suite
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/users/{user}/suspend', [AdminUserController::class, 'suspend'])->name('users.suspend');
        Route::post('/users/{user}/restore', [AdminUserController::class, 'restore'])->name('users.restore');
        Route::post('/users/{user}/reevaluate', [AdminUserController::class, 'reevaluate'])->name('users.reevaluate');

        // Invitation Feed & Content Moderation
        Route::get('/events', [AdminEventModerationController::class, 'index'])->name('events.index');
        Route::post('/events/{event}/suspend', [AdminEventModerationController::class, 'suspend'])->name('events.suspend');
        Route::post('/events/{event}/restore', [AdminEventModerationController::class, 'restore'])->name('events.restore');

        // Template Engine Management
        Route::get('/templates', [AdminTemplateController::class, 'index'])->name('templates.index');
        Route::get('/templates/create', [AdminTemplateController::class, 'create'])->name('templates.create');
        Route::post('/templates', [AdminTemplateController::class, 'store'])->name('templates.store');
        Route::get('/templates/{template}/edit', [AdminTemplateController::class, 'edit'])->name('templates.edit');
        Route::put('/templates/{template}', [AdminTemplateController::class, 'update'])->name('templates.update');
        Route::post('/templates/{template}/toggle', [AdminTemplateController::class, 'toggleActive'])->name('templates.toggle');

        // Celebration Category Management
        Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::post('/categories/{category}/toggle', [AdminCategoryController::class, 'toggleActive'])->name('categories.toggle');

        // Platform Settings & Cache Maintenance
        Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings.index');
        Route::put('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');
        Route::post('/settings/clear-cache', [AdminSettingsController::class, 'clearCache'])->name('settings.clear-cache');

        // Immutable Audit Trail
        Route::get('/audit-logs', [AdminAuditLogController::class, 'index'])->name('audit-logs.index');
    });
});
