<?php

use App\Http\Controllers\ComingSoonController;
use Illuminate\Support\Facades\Route;

// Public Coming Soon Landing Page
Route::get('/', [ComingSoonController::class, 'index'])->name('home');

// Early Access / Launch Notification Subscription
Route::post('/subscribe', [ComingSoonController::class, 'subscribe'])->name('subscribe');
