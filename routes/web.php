<?php

use App\Http\Controllers\FeedController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LogWinController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Social Auth Routes
Route::get('/auth/{provider}/redirect', [SocialController::class, 'redirect'])->name('social.redirect');
Route::get('/auth/{provider}/callback', [SocialController::class, 'callback'])->name('social.callback');

// Splash / Landing
Route::get('/', [OnboardingController::class, 'welcome'])->name('welcome');

// Auth (Breeze handled routes)
require __DIR__.'/auth.php';

// Protected App Routes
Route::middleware(['auth'])->group(function () {
    // Onboarding additional steps (auth required to save progress)
    Route::get('/onboarding/role', [OnboardingController::class, 'role'])->name('onboarding.role');
    Route::post('/onboarding/role', [OnboardingController::class, 'storeRole'])->name('onboarding.role.store');
    Route::get('/onboarding/social', [OnboardingController::class, 'social'])->name('onboarding.social');
    Route::get('/onboarding/tutorial', [OnboardingController::class, 'tutorial'])->name('onboarding.tutorial');

    // Main Dashboard
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    
    // Tasks
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks');
    
    // Community Feed
    Route::get('/feed', [FeedController::class, 'index'])->name('feed');
    Route::post('/feed/cheer/{id}', [FeedController::class, 'cheer'])->name('feed.cheer');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('/profile/settings', [ProfileController::class, 'updateSettings'])->name('profile.settings.update');
    
    // Utilities
    Route::get('/logwin', [LogWinController::class, 'index'])->name('logwin');
    Route::post('/logwin', [LogWinController::class, 'store'])->name('logwin.store');
    
    Route::get('/premium', fn() => view('premium', ['active' => 'profile']))->name('premium');
    Route::post('/subscription/checkout', [SubscriptionController::class, 'checkout'])->name('subscription.checkout');
    Route::get('/subscription/callback', [SubscriptionController::class, 'callback'])->name('subscription.callback');
});
