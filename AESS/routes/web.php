
<?php

use App\Http\Controllers\ChildCommunicationController;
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
use App\Http\Controllers\RecordVoiceController;
// Home Page
Route::get('/', function () {
    return view('/index');
});

// Login Page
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

// Logout
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');
// NGO Admin Login
Route::get('/admin/login', [AdminLoginController::class, 'showLogin'])
    ->name('admin.login');

Route::post('/admin/login', [AdminLoginController::class, 'login'])
    ->name('admin.login.submit');

Route::post('/admin/logout', [AdminLoginController::class, 'logout'])
    ->name('admin.logout');
// Protected Parent Pages
Route::middleware('auth')->group(function () {

    // Parent Dashboard
    Route::get('/parent/dashboard', [ParentDashboardController::class, 'index'])
        ->name('parent.dashboard');

    // Parent Home
    Route::get('/parent/home', [ParentHomeController::class, 'index'])
        ->name('parent.home');

    // Child Profile
    Route::get('/parent/child-profile', [ChildProfileController::class, 'create'])
        ->name('parent.child-profile.create');

    Route::post('/parent/child-profile', [ChildProfileController::class, 'store'])
        ->name('parent.child-profile.store');

    // Parent BPPOKU Profile
    Route::get('/parent/profile', [ParentProfileController::class, 'index'])
        ->name('parent.profile');

    Route::post('/parent/profile', [ParentProfileController::class, 'store'])
        ->name('parent.profile.store');
        // Record Parent Voice
Route::get('/parent/record-voice', [RecordVoiceController::class, 'index'])
    ->name('parent.record-voice');

Route::post('/parent/record-voice/upload', [RecordVoiceController::class, 'upload'])
    ->name('parent.record-voice.upload');

});

    Route::post('/parent/record-voice/upload', [RecordVoiceController::class, 'upload'])
        ->name('parent.record-voice.upload');

}); // End of auth group


// Child Communication Assistance (AAC)
Route::get('/child/communication', [ChildCommunicationController::class, 'index'])
    ->name('child.communication');

Route::post('/child/communication/log', [ChildCommunicationController::class, 'log'])
    ->name('child.communication.log');
