<?php

use App\Http\Controllers\PlaylistsApiController;
use App\Http\Middleware\ApiKeyAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/playlists', [PlaylistsApiController::class, 'index'])
    ->middleware(ApiKeyAuth::class)
    ->name('api.playlists.index');
