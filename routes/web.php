<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MarketplaceController;

Route::get('/',               [MarketplaceController::class, 'index'])->name('home');
Route::get('/onboarding',     [MarketplaceController::class, 'onboarding'])->name('onboarding');
Route::post('/onboarding',    [MarketplaceController::class, 'saveProfile'])->name('onboarding.save');
Route::get('/feed',           [MarketplaceController::class, 'feed'])->name('feed');
Route::get('/internships',    [MarketplaceController::class, 'internships'])->name('internships');
Route::get('/my-projects',    [MarketplaceController::class, 'myProjects'])->name('my-projects');
Route::get('/profile',        [MarketplaceController::class, 'profile'])->name('profile');
Route::post('/profile',       [MarketplaceController::class, 'updateProfile'])->name('profile.update');
Route::post('/projects/{id}/status', [MarketplaceController::class, 'updateStatus'])->name('projects.status');
Route::post('/reset',         [MarketplaceController::class, 'reset'])->name('reset');
