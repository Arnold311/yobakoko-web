<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\NdabController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/chat', function () {
    return view('pages.chat');
})->name('chat');

Route::get('/explorer', [NdabController::class, 'index'])->name('explorer');

Route::prefix('api')->middleware('throttle:120,1')->group(function () {
    Route::get('/ndabs', [NdabController::class, 'search'])->name('api.ndabs.search');
    Route::get('/ndabs/{ndab}', [NdabController::class, 'show'])->name('api.ndabs.show');
});

// Chat API - proxy securise vers le backend PNDAB
// Quota : 20 req/min anonyme, 60 req/min connecte
Route::prefix('api/chat')->group(function () {
    Route::post('/', [ChatController::class, 'send'])
        ->middleware('throttle:chat')
        ->name('api.chat.send');
    Route::get('/conversations', [ChatController::class, 'index'])
        ->name('api.chat.conversations');
    Route::get('/conversations/{conversation}/messages', [ChatController::class, 'messages'])
        ->name('api.chat.messages');
    Route::put('/conversations/{conversation}', [ChatController::class, 'rename'])
        ->middleware('auth')
        ->name('api.chat.rename');
    Route::delete('/conversations/{conversation}', [ChatController::class, 'destroy'])
        ->middleware('auth')
        ->name('api.chat.destroy');
    Route::get('/conversations/{conversation}/share', [ChatController::class, 'share'])
        ->middleware('auth')
        ->name('api.chat.share');
    Route::post('/messages/{message}/feedback', [ChatController::class, 'feedback'])
        ->name('api.chat.feedback');
});

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

// Auth routes (guests only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::delete('/profile/avatar', [ProfileController::class, 'deleteAvatar'])->name('profile.avatar.delete');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin (authenticated + admin role)
Route::get('/admin', [AdminController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin');
