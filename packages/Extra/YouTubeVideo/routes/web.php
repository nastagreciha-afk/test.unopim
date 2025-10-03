<?php

use Extra\YouTubeVideo\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

Route::group([
    'prefix'     => config('app.admin_url'),
    'middleware' => ['web', 'admin'],
], function () {
    Route::get('/youtube', [VideoController::class, 'index'])
        ->name('admin.youtube.index');

    Route::get('/youtube/create', [VideoController::class, 'create'])
        ->name('admin.youtube.create');

    Route::post('/youtube', [VideoController::class, 'store'])
        ->name('admin.youtube.store');

    Route::delete('/youtube/{id}', [VideoController::class, 'destroy'])
        ->name('admin.youtube.destroy');
});
