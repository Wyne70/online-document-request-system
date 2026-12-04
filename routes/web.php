<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\FcmTokenController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DocumentRequestController;
use App\Http\Controllers\Admin\DocumentTypeController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\PaymentVerificationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SmsController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\DocumentRequestController as StudentDocumentRequestController;
use App\Http\Controllers\Student\NotificationController as StudentNotificationController;
use App\Http\Controllers\Student\PaymentController as StudentPaymentController;
use App\Http\Controllers\Student\ProfileController as StudentProfileController;
use App\Http\Controllers\Student\TrackingController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Guest Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

    // Password reset (guest-only)
    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');

    // Dedicated administrator login (separate URL, separate page).
    // Same users table; only role=admin accounts may authenticate.
    Route::get('/admin/login', [\App\Http\Controllers\Auth\AdminLoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [\App\Http\Controllers\Auth\AdminLoginController::class, 'login'])->name('admin.login.submit');

    // Social OAuth (Google / Facebook) — guest-only, manual user action required
    Route::get('/auth/{provider}/redirect', [SocialAuthController::class, 'redirect'])
        ->whereIn('provider', ['google', 'facebook'])->name('social.redirect');
    Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'callback'])
        ->whereIn('provider', ['google', 'facebook'])->name('social.callback');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

    // Firebase web push device registration (authenticated students/admins)
    Route::post('/fcm/token', [FcmTokenController::class, 'register'])->name('fcm.register');
    Route::delete('/fcm/token', [FcmTokenController::class, 'remove'])->name('fcm.remove');
    Route::get('/fcm/token/status', [FcmTokenController::class, 'status'])->name('fcm.status');
});

/*
|--------------------------------------------------------------------------
| Administrator Routes (role: admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Document Request Management
        Route::get('/requests', [DocumentRequestController::class, 'index'])->name('requests.index');
        Route::get('/requests/counts', [DocumentRequestController::class, 'counts'])->name('requests.counts');
        Route::get('/requests/pending', [DocumentRequestController::class, 'pending'])->name('requests.pending');
        Route::get('/requests/{id}', [DocumentRequestController::class, 'show'])->whereNumber('id')->name('requests.show');
        Route::post('/requests/{id}/approve', [DocumentRequestController::class, 'approve'])->whereNumber('id')->name('requests.approve');
        Route::post('/requests/{id}/reject', [DocumentRequestController::class, 'reject'])->whereNumber('id')->name('requests.reject');
        Route::post('/requests/{id}/status', [DocumentRequestController::class, 'updateStatus'])->whereNumber('id')->name('requests.update-status');

        // Payment Management
        Route::get('/payments', [PaymentVerificationController::class, 'index'])->name('payments.index');
        Route::get('/payments/{id}/verify', [PaymentVerificationController::class, 'showVerify'])->whereNumber('id')->name('payments.verify');
        Route::get('/payments/{id}/receipt', [PaymentVerificationController::class, 'viewReceipt'])->whereNumber('id')->name('payments.receipt');
        Route::post('/payments/{id}/verify', [PaymentVerificationController::class, 'verify'])->whereNumber('id')->name('payments.confirm');
        Route::post('/payments/{id}/reject', [PaymentVerificationController::class, 'reject'])->whereNumber('id')->name('payments.reject');

        // Document Type Management
        Route::get('/document-types', [DocumentTypeController::class, 'index'])->name('document-types.index');
        Route::get('/document-types/create', [DocumentTypeController::class, 'create'])->name('document-types.create');
        Route::post('/document-types', [DocumentTypeController::class, 'store'])->name('document-types.store');
        Route::get('/document-types/{id}/edit', [DocumentTypeController::class, 'edit'])->whereNumber('id')->name('document-types.edit');
        Route::put('/document-types/{id}', [DocumentTypeController::class, 'update'])->whereNumber('id')->name('document-types.update');
        Route::post('/document-types/{id}/toggle', [DocumentTypeController::class, 'toggle'])->whereNumber('id')->name('document-types.toggle');

        // Student Management
        Route::get('/students', [StudentController::class, 'index'])->name('students.index');
        Route::get('/students/{id}', [StudentController::class, 'show'])->whereNumber('id')->name('students.show');
        Route::put('/students/{id}', [StudentController::class, 'update'])->whereNumber('id')->name('students.update');
        Route::post('/students/{id}/deactivate', [StudentController::class, 'deactivate'])->whereNumber('id')->name('students.deactivate');
        Route::post('/students/{id}/reactivate', [StudentController::class, 'reactivate'])->whereNumber('id')->name('students.reactivate');

        // User Accounts
        Route::get('/users', [UserController::class, 'index'])->name('users.index');

        // Notifications to students
        Route::post('/notifications/send', [NotificationController::class, 'send'])->name('notifications.send');

        // Reports
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

        // Audit Logs
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');

        // System Settings
        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
        // Claim verification (reference-number search + release recording)
        Route::get('/claiming', [\App\Http\Controllers\Admin\ClaimVerificationController::class, 'search'])->name('claiming.search');
        Route::post('/claiming/release', [\App\Http\Controllers\Admin\ClaimVerificationController::class, 'release'])->name('claiming.release');

        // SMS notification management
        Route::get('/sms', [SmsController::class, 'index'])->name('sms.index');
        Route::post('/sms/{sms}/retry', [SmsController::class, 'retry'])->whereNumber('sms')->name('sms.retry');
    });

/*
|--------------------------------------------------------------------------
| Student Routes (role: student)
|--------------------------------------------------------------------------
*/
Route::prefix('student')
    ->name('student.')
    ->middleware(['auth', 'role:student'])
    ->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');

        // Document Requests
        Route::get('/requests', [StudentDocumentRequestController::class, 'index'])->name('requests.index');
        Route::get('/requests/create', [StudentDocumentRequestController::class, 'create'])->name('requests.create');
        Route::post('/requests', [StudentDocumentRequestController::class, 'store'])->name('requests.store');
        Route::get('/requests/history', [StudentDocumentRequestController::class, 'history'])->name('requests.history');
        Route::get('/requests/statuses', [\App\Http\Controllers\Student\RequestStatusController::class, 'statuses'])->name('requests.statuses');
        Route::get('/requests/{id}', [StudentDocumentRequestController::class, 'show'])->whereNumber('id')->name('requests.show');

        // Tracking by reference number
        Route::post('/track', [TrackingController::class, 'track'])->name('track');

        // Payments
        Route::get('/payments/upload', [StudentPaymentController::class, 'showUploadForm'])->name('payments.upload');
        Route::post('/payments/upload', [StudentPaymentController::class, 'upload'])->name('payments.upload-file');
        Route::get('/requests/{id}/receipt', [StudentPaymentController::class, 'download'])->whereNumber('id')->name('payments.receipt');

        // Notifications
        Route::get('/notifications', [StudentNotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{id}/read', [StudentNotificationController::class, 'markRead'])->name('notifications.read');
        Route::post('/notifications/read-all', [StudentNotificationController::class, 'markAllRead'])->name('notifications.read-all');

        // Mobile number verification (SMS OTP)
        Route::post('/mobile/verify/send', [\App\Http\Controllers\Student\MobileVerificationController::class, 'send'])->name('mobile.send');
        Route::post('/mobile/verify/confirm', [\App\Http\Controllers\Student\MobileVerificationController::class, 'confirm'])->name('mobile.confirm');

        // Profile
        Route::get('/profile', [StudentProfileController::class, 'index'])->name('profile.index');
        Route::put('/profile', [StudentProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/password', [StudentProfileController::class, 'updatePassword'])->name('profile.password');
    });
