<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OAuthController;

Route::get('/', function(){ return redirect()->route('login'); });

// Auth
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Profile
Route::middleware('auth')->group(function(){
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/tokens', [OAuthController::class, 'tokens'])->name('tokens');
    Route::post('/tokens/revoke', [OAuthController::class, 'revoke'])->name('tokens.revoke');
});

// Admin
Route::middleware('auth')->prefix('admin')->group(function(){
    Route::get('/users', [AdminController::class, 'index'])->name('admin.users');
    Route::post('/users/{id}/promote', [AdminController::class, 'promote']);
    Route::post('/users/{id}/demote', [AdminController::class, 'demote']);
    Route::post('/users/{id}/ban', [AdminController::class, 'ban']);
    Route::post('/users/{id}/unban', [AdminController::class, 'unban']);
    Route::post('/users/{id}/reset-password', [AdminController::class, 'resetPassword']);
});
