<?php

use App\Http\Controllers\ApiKeyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\TrackController;
use App\Http\Middleware\IsAdmin;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/', [TrackController::class, 'index'])->name('tracks.index');

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    Route::resource('playlists', PlaylistController::class);
    Route::resource('api-keys', ApiKeyController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::middleware(IsAdmin::class)->group(function () {
        Route::prefix('tracks')->name('tracks.')->group(function () {
            Route::get('create', [TrackController::class, 'create'])->name('create');
            Route::post('/', [TrackController::class, 'store'])->name('store');
            Route::get('{track}/edit', [TrackController::class, 'edit'])->name('edit');
            Route::put('{track}', [TrackController::class, 'update'])->name('update');
            Route::delete('{track}', [TrackController::class, 'destroy'])->name('destroy');
        });
    });
});
