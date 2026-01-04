<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SubscribeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function (){
    return view('welcome');
});

Route::middleware('guest')->group(function() {
    // //Login
    // Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    // Route::post('/login', [AuthController::class, 'login']);

    // // Register
    // Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    // Route::post('/register', [AuthController::class, 'register']);



});

Route::middleware('auth')->group(function() {
    // Subscribe
    Route::get('/subscribe/plans', [SubscribeController::class, 'showPlan'])->name('plans');

    // dashboard
    Route::get('/dashboard', function() {
        return view('dashboard');
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
