<?php

use App\Http\Controllers\AiPreviewController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportHtmlController;
use App\Http\Controllers\FunnelController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicFunnelController;
use App\Http\Controllers\RegenerateSectionController;
use App\Http\Controllers\SalesPageController;
use App\Http\Middleware\EnsureNotInPublicMode;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', EnsureNotInPublicMode::class])->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::resource('funnels', FunnelController::class)->only(['index', 'create', 'store', 'show', 'edit', 'update']);
    Route::post('/funnels/{funnel}/regenerate-section', [FunnelController::class, 'regenerateSection'])->name('funnels.regenerate-section');
    Route::patch('/funnels/{funnel}/publish', [FunnelController::class, 'togglePublish'])->name('funnels.publish');
    Route::post('/ai/generate-preview', AiPreviewController::class)->name('ai.preview');

    Route::resource('sales-pages', SalesPageController::class)->only(['index', 'show', 'destroy']);
    Route::post('/sales-pages/{salesPage}/regenerate', RegenerateSectionController::class)->name('sales-pages.regenerate');
    Route::get('/sales-pages/{salesPage}/export', ExportHtmlController::class)->name('sales-pages.export');
});

Route::get('/f/{funnel:slug}', [PublicFunnelController::class, 'show'])->name('funnels.public.show');
Route::post('/f/{funnel:slug}/lead', [PublicFunnelController::class, 'storeLead'])->name('funnels.public.leads.store');
