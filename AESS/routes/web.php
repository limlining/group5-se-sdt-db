
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ParentDashboardController;
use App\Http\Controllers\ParentHomeController;
use App\Http\Controllers\ChildProfileController;
use App\Http\Controllers\ParentProfileController;
use App\Http\Controllers\SignUpController;
use App\Http\Controllers\ForgotPasswordController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ParentScreeningController;
use App\Http\Controllers\RecordVoiceController;
use App\Http\Controllers\ChildCommunicationController;
use App\Http\Controllers\ParentNotificationController;


// ==========================================
// Home Page
// ==========================================

Route::get('/', function () {
    return view('index');
});


// ==========================================
// Authentication
// ==========================================

// Login
Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.submit');

// Sign Up
Route::get('/signup', [SignUpController::class, 'showSignup'])
    ->name('signup');

Route::post('/signup', [SignUpController::class, 'signup'])
    ->name('signup.submit');

// Forgot Password
Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotPassword'])
    ->name('password.request');

Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])
    ->name('password.email');

// Reset Password
Route::get('/reset-password', [ResetPasswordController::class, 'showResetPassword'])
    ->name('password.reset');

Route::post('/reset-password', [ResetPasswordController::class, 'resetPassword'])
    ->name('password.update');

// Logout (support both POST form and direct GET navigation safely)
Route::match(['get', 'post'], '/logout', [LoginController::class, 'logout'])
    ->name('logout');


// ==========================================
// NGO Admin Login
// ==========================================

Route::get('/admin/login', [AdminLoginController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminLoginController::class, 'login'])
    ->name('admin.login.submit');

Route::match(['get', 'post'], '/admin/logout', [AdminLoginController::class, 'logout'])
    ->name('admin.logout');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/reports', [AdminDashboardController::class, 'reports'])->name('reports');
    Route::get('/reports/charts', [AdminDashboardController::class, 'charts'])->name('reports.charts');
    Route::get('/reports/export', [AdminDashboardController::class, 'exportCsv'])->name('reports.export');
<<<<<<< Updated upstream
    Route::post('/reports/bulk-delete', [AdminDashboardController::class, 'bulkDeleteReports'])->name('reports.bulk-delete');
    Route::get('/reports/{reportId}', [AdminDashboardController::class, 'showReport'])->name('reports.show');
    Route::delete('/reports/{reportId}', [AdminDashboardController::class, 'deleteReport'])->name('reports.delete');
    Route::post('/reports/{reportId}/email', [AdminDashboardController::class, 'contactParent'])->name('reports.email');
    Route::get('/parents', [AdminDashboardController::class, 'parents'])->name('parents');
    Route::post('/parents/bulk-delete', [AdminDashboardController::class, 'bulkDeleteParents'])->name('parents.bulk-delete');
    Route::get('/parents/{userId}', [AdminDashboardController::class, 'showParent'])->name('parents.show');
    Route::delete('/parents/{userId}', [AdminDashboardController::class, 'deleteParent'])->name('parents.delete');
    Route::post('/parents/{userId}/email', [AdminDashboardController::class, 'contactParentByUser'])->name('parents.email');
    Route::get('/appointments', [AdminDashboardController::class, 'appointments'])->name('appointments');
    Route::post('/appointments', [AdminDashboardController::class, 'storeAppointment'])->name('appointments.store');
    Route::post('/appointments/bulk-delete', [AdminDashboardController::class, 'bulkDeleteAppointments'])->name('appointments.bulk-delete');
    Route::post('/appointments/{appointmentId}/status', [AdminDashboardController::class, 'updateAppointmentStatus'])->name('appointments.status');
    Route::post('/appointments/{appointmentId}/resend', [AdminDashboardController::class, 'resendAppointmentEmail'])->name('appointments.resend');
    Route::delete('/appointments/{appointmentId}', [AdminDashboardController::class, 'deleteAppointment'])->name('appointments.delete');
=======
    Route::get('/reports/{reportId}', [AdminDashboardController::class, 'showReport'])->name('reports.show');
    Route::post('/reports/{reportId}/email', [AdminDashboardController::class, 'contactParent'])->name('reports.email');
>>>>>>> Stashed changes
    Route::get('/high-risk', [AdminDashboardController::class, 'highRisk'])->name('high-risk');
    Route::get('/questions', [AdminDashboardController::class, 'questions'])->name('questions');
    Route::post('/questions/{number}', [AdminDashboardController::class, 'updateQuestion'])->name('questions.update');
    Route::delete('/questions/{number}', [AdminDashboardController::class, 'deleteQuestion'])->name('questions.delete');
    Route::post('/questions/restore/defaults', [AdminDashboardController::class, 'restoreQuestions'])->name('questions.restore');
    Route::get('/calendar', [AdminDashboardController::class, 'calendar'])->name('calendar');
});


// ==========================================
// Protected Parent & Child Pages
// ==========================================

Route::middleware('auth')->group(function () {

    // Parent Dashboard
    Route::get('/parent/dashboard', [ParentDashboardController::class, 'index'])
        ->name('parent.dashboard');

    // Parent Home / Mode Selection
    Route::get('/parent/home', [ParentHomeController::class, 'index'])
        ->name('parent.home');

    // Child Profile (Multi-Child Support: Add, Edit, Switch Active, Delete)
    Route::get('/parent/child-profile', [ChildProfileController::class, 'create'])
        ->name('parent.child-profile.create');

    Route::post('/parent/child-profile', [ChildProfileController::class, 'store'])
        ->name('parent.child-profile.store');

    Route::post('/parent/active-child', [ChildProfileController::class, 'switchActive'])
        ->name('parent.active-child.switch');

    Route::delete('/parent/child-profile/{childId}', [ChildProfileController::class, 'destroy'])
        ->name('parent.child-profile.delete');

    // Parent BPPOKU Profile
    Route::get('/parent/profile', [ParentProfileController::class, 'index'])
        ->name('parent.profile');

    Route::post('/parent/profile', [ParentProfileController::class, 'store'])
        ->name('parent.profile.store');

<<<<<<< Updated upstream
    // Record Parent Voice (Synced with Child Communication Board)
=======
    // Record Parent Voice
>>>>>>> Stashed changes
    Route::get('/parent/record-voice', [RecordVoiceController::class, 'index'])
        ->name('parent.record-voice');

    Route::post('/parent/record-voice/upload', [RecordVoiceController::class, 'upload'])
        ->name('parent.record-voice.upload');

<<<<<<< Updated upstream
    Route::delete('/parent/record-voice/delete', [RecordVoiceController::class, 'deleteCardVoice'])
        ->name('parent.record-voice.delete');


    // ======================================
    // M-CHAT-R Screening & Own Reports (Parent only sees own user's data)
    // ======================================

    Route::get('/parent/screening', [ParentScreeningController::class, 'intro'])
        ->name('parent.screening');

    Route::get('/parent/screening/questions', [ParentScreeningController::class, 'questions'])
        ->name('parent.screening.questions');

    Route::post('/parent/screening/submit', [ParentScreeningController::class, 'submit'])
        ->name('parent.screening.submit');

    Route::get('/parent/screening/result/{reportId}', [ParentScreeningController::class, 'result'])
        ->name('parent.screening.result');

    Route::post('/parent/screening/result/{reportId}/share', [ParentScreeningController::class, 'shareWithNgo'])
        ->name('parent.screening.share');

    Route::get('/parent/reports', [ParentScreeningController::class, 'reportsIndex'])
        ->name('parent.reports');

    Route::get('/parent/reports/{reportId}', [ParentScreeningController::class, 'report'])
        ->name('parent.reports.show');


    // ======================================
    // Child Communication Assistance (AAC)
    // ======================================

=======

    // ======================================
    // M-CHAT-R Screening & Own Reports (Parent only sees own user's data)
    // ======================================

    Route::get('/parent/screening', [ParentScreeningController::class, 'intro'])
        ->name('parent.screening');

    Route::get('/parent/screening/questions', [ParentScreeningController::class, 'questions'])
        ->name('parent.screening.questions');

    Route::post('/parent/screening/submit', [ParentScreeningController::class, 'submit'])
        ->name('parent.screening.submit');

    Route::get('/parent/screening/result/{reportId}', [ParentScreeningController::class, 'result'])
        ->name('parent.screening.result');

    Route::post('/parent/screening/result/{reportId}/share', [ParentScreeningController::class, 'shareWithNgo'])
        ->name('parent.screening.share');

    Route::get('/parent/reports', [ParentScreeningController::class, 'reportsIndex'])
        ->name('parent.reports');

    Route::get('/parent/reports/{reportId}', [ParentScreeningController::class, 'report'])
        ->name('parent.reports.show');


    // ======================================
    // Child Communication Assistance (AAC)
    // ======================================

>>>>>>> Stashed changes
    Route::get('/child/communication', [ChildCommunicationController::class, 'index'])
        ->name('child.communication');

    Route::post('/child/communication/log', [ChildCommunicationController::class, 'log'])
        ->name('child.communication.log');

    Route::post('/child/communication/settings', [ChildCommunicationController::class, 'saveSettings'])
        ->name('child.communication.settings');

    Route::post('/child/communication/record-voice', [ChildCommunicationController::class, 'recordCardVoice'])
        ->name('child.communication.record-voice');

    Route::delete('/child/communication/record-voice', [ChildCommunicationController::class, 'deleteCardVoice'])
        ->name('child.communication.delete-voice');


    // ======================================
    // Notification & Reminder Settings (MySQL)
    // ======================================

    Route::get('/parent/notifications', [ParentNotificationController::class, 'index'])
        ->name('parent.notifications');

    Route::get('/parent/notifications/settings', [ParentNotificationController::class, 'settings'])
        ->name('parent.notifications.settings');

    Route::post('/parent/notifications/settings', [ParentNotificationController::class, 'saveSettings'])
        ->name('parent.notifications.settings.save');

    Route::post('/parent/notifications/settings/reset', [ParentNotificationController::class, 'resetSettings'])
        ->name('parent.notifications.settings.reset');

    Route::post('/parent/notifications/rescreen', [ParentNotificationController::class, 'addRescreenReminder'])
        ->name('parent.notifications.rescreen');

    Route::post('/parent/notifications/{reminderId}/read', [ParentNotificationController::class, 'markRead'])
        ->name('parent.notifications.read');

});
