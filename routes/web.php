<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Portal\DashboardController;

// Public Welcome Page
Route::get('/', [DashboardController::class, 'welcome'])->name('welcome');

// --- Authentication (Auth) ---
Route::prefix('login')->group(function () {
    Route::get('/', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/verify-id', [LoginController::class, 'verifyLoginId'])->name('login.verify.id');
    Route::get('/password', [LoginController::class, 'showLoginPassword'])->name('login.password');
    Route::post('/', [LoginController::class, 'login'])->name('login.post');
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// --- Registration ---
Route::prefix('register')->group(function () {
    Route::get('/check', [RegisterController::class, 'showRegistrationCheck'])->name('register.check');
    Route::post('/check', [RegisterController::class, 'verifyRegistrationId'])->name('register.check.post');
    
    Route::get('/etudiant', [RegisterController::class, 'showRegister'])->name('register.etudiant');
    Route::post('/etudiant', [RegisterController::class, 'registerEtudiant'])->name('register.etudiant.post');
    
    Route::get('/agent', [RegisterController::class, 'showRegister'])->name('register.agent');
    Route::post('/agent', [RegisterController::class, 'registerAgent'])->name('register.agent.post');
});

// --- Password Reset ---
Route::prefix('forgot-password')->group(function () {
    Route::get('/', [PasswordResetController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/verify', [PasswordResetController::class, 'verifyForgotPassword'])->name('password.verify');
    Route::post('/email', [PasswordResetController::class, 'sendNewPassword'])->name('password.email');
});

// --- Pre-Inscription ---
Route::prefix('pre-inscription')->group(function () {
    Route::get('/', [\App\Http\Controllers\Portal\PreInscriptionController::class, 'show'])->name('pre_inscription.show');
    Route::post('/', [\App\Http\Controllers\Portal\PreInscriptionController::class, 'store'])->name('pre_inscription.store');
    Route::get('/recu', [\App\Http\Controllers\Portal\PreInscriptionController::class, 'downloadRecu'])->name('pre_inscription.recu');
});

// --- Portal (Dashboard) ---
Route::prefix('portal')->group(function () {
    Route::get('/etudiant', [DashboardController::class, 'successEtudiant'])->name('success.etudiant');
    Route::get('/agent', [DashboardController::class, 'successAgent'])->name('success.agent');
    
    // Agent specific routes
    Route::prefix('agent')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Agent\AgentDashboardController::class, 'index'])->name('agent.dashboard');
        Route::get('/student/{id}', [\App\Http\Controllers\Agent\AgentDashboardController::class, 'showStudent'])->name('agent.student.details');
        Route::post('/student/{id}/status', [\App\Http\Controllers\Agent\AgentDashboardController::class, 'updateStatus'])->name('agent.student.status');
        Route::get('/export', [\App\Http\Controllers\Agent\AgentDashboardController::class, 'exportExcel'])->name('agent.export');
        Route::get('/profile', [\App\Http\Controllers\Agent\AgentDashboardController::class, 'profile'])->name('agent.profile');
        Route::post('/profile', [\App\Http\Controllers\Agent\AgentDashboardController::class, 'updateProfile'])->name('agent.profile.update');
    });

    // Unified Password Change Route
    Route::post('/change-password', [DashboardController::class, 'changePassword'])->name('profile.change_password');

    // Etudiant specific routes
    Route::prefix('etudiant')->group(function () {
        Route::get('/profile', [\App\Http\Controllers\Etudiant\EtudiantDashboardController::class, 'profile'])->name('etudiant.profile');
        Route::post('/profile', [\App\Http\Controllers\Etudiant\EtudiantDashboardController::class, 'updateProfile'])->name('etudiant.profile.update');
    });
});

