<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\BpoController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Official\ReferralController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CaseManagementController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ConfirmPasswordController;
use App\Http\Controllers\Admin\AdminIncidentsController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\Admin\AnalyticsController as AdminAnalyticsController;

// ==============================
// Public Routes
// ==============================
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');
Route::view('/privacy-policy', 'static.privacy')->name('privacy');
Route::view('/terms-of-service', 'static.terms')->name('terms');

// ==============================
// Authentication Routes
// ==============================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// OTP verification
Route::get('/verify-otp', [LoginController::class, 'showOtpForm'])->name('otp.verify');
Route::post('/verify-otp', [LoginController::class, 'verifyOtp']);
Route::post('/resend-otp', [LoginController::class, 'resendOtp'])->name('otp.resend');

// Password reset
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');
Route::get('password/confirm', [ConfirmPasswordController::class, 'showConfirmForm'])->name('password.confirm');
Route::post('password/confirm', [ConfirmPasswordController::class, 'confirm']);

// ==============================
// Authenticated Routes
// ==============================
Route::middleware(['auth'])->group(function () {

    // Dashboard redirect based on role
    Route::get('/dashboard', function () {
        $user = auth()->user();
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isBarangayOfficial()) {
            return redirect()->route('official.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    })->name('dashboard');

    // User dashboard
    Route::get('/user/dashboard', [DashboardController::class, 'userDashboard'])->name('user.dashboard');

    // ==============================
    // Profile Routes
    // ==============================
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/picture', [ProfileController::class, 'updatePicture'])->name('profile.update-picture');
    Route::delete('/profile/picture', [ProfileController::class, 'removePicture'])->name('profile.remove-picture');
    Route::get('/change-password', [ProfileController::class, 'changePasswordForm'])->name('change-password');
    Route::patch('/change-password', [ProfileController::class, 'updatePassword'])->name('password.update');

    // ==============================
    // Incidents (User)
    // ==============================
    Route::resource('incidents', IncidentController::class);
    Route::patch('/incidents/{incident}/status', [IncidentController::class, 'updateStatus'])->name('incidents.update-status');
    Route::post('/incidents/bulk-action', [IncidentController::class, 'bulkAction'])->name('incidents.bulk-action');
    Route::get('/incidents/export', [IncidentController::class, 'export'])->name('incidents.export');

    // ==============================
    // Notifications
    // ==============================
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');
        Route::post('/{id}/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.mark-read');
        Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
        Route::post('/clear-all', [NotificationController::class, 'clearAll'])->name('notifications.clear-all');
        Route::get('/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
    });

    // ==============================
    // Official Routes
    // ==============================
    Route::prefix('official')->name('official.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'officialDashboard'])->name('dashboard');

        // BPO routes
        Route::resource('bpo', BpoController::class);
        Route::get('/bpo/{bpo}/download', [BpoController::class, 'download'])->name('bpo.download');
        Route::get('/bpo/{bpo}/print', [BpoController::class, 'print'])->name('bpo.print');
        Route::patch('/bpo/{bpo}/status', [BpoController::class, 'updateStatus'])->name('bpo.update-status');

        // Referral routes
        Route::resource('referrals', ReferralController::class);
        Route::get('/referrals/{referral}/download', [ReferralController::class, 'download'])->name('referrals.download');
        Route::patch('/referrals/{referral}/status', [ReferralController::class, 'updateStatus'])->name('referrals.updateStatus');
    });

    // ==============================
    // Direct BPO Routes (for convenience)
    // ==============================
    Route::get('/bpo', [BpoController::class, 'index'])->name('bpo.index');
    Route::get('/bpo/{id}', [BpoController::class, 'show'])->name('bpo.show');
});

// ==============================
// Admin Routes
// ==============================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // User management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::patch('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');

    // Incident management
    Route::get('/incidents', [IncidentController::class, 'adminIndex'])->name('incidents');
    Route::delete('/incidents/bulk-delete', [IncidentController::class, 'bulkDestroy'])->name('incidents.bulk-delete');
    Route::delete('/incidents/{incident}', [IncidentController::class, 'destroy'])->name('incidents.destroy');
    Route::get('/incidents/export', [AdminIncidentsController::class, 'export'])->name('incidents.export');

    // Activity logs
    Route::get('/activity-logs', [AdminController::class, 'activityLogs'])->name('activity-logs');

    // System settings
    Route::get('/settings', [AdminController::class, 'systemSettings'])->name('settings');
    Route::patch('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');

    // Reports
    Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
    Route::post('/reports/generate', [AdminController::class, 'generateReport'])->name('reports.generate');
    Route::get('/reports/generate', [AdminController::class, 'generateReport'])->name('reports.generate.get');

    // Analytics
    Route::get('/analytics', [AdminAnalyticsController::class, 'index'])->name('analytics');
    Route::get('/analytics/export', [AdminAnalyticsController::class, 'export'])->name('analytics.export');
});

// (Removed duplicate admin analytics group with restrictive middleware to avoid 403 for authorized users)

// ==============================
// Case Management
// ==============================
Route::prefix('cases')->name('cases.')->group(function () {
    Route::post('{case}/process', [CaseManagementController::class, 'processCase'])->name('process');
    Route::post('{case}/refer', [CaseManagementController::class, 'referToAgency'])->name('refer');
    Route::post('{case}/escalate', [CaseManagementController::class, 'escalateCase'])->name('escalate');
    Route::post('{case}/resolve', [CaseManagementController::class, 'resolveCase'])->name('resolve');
});
