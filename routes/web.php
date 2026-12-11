<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::inertia('listings', 'listings/Index')->name('listings.index');
    Route::inertia('searches', 'searches/Index')->name('searches.index');
    Route::inertia('duplicates', 'duplicates/Index')->name('duplicates.index');
    Route::inertia('sources', 'sources/Index')->name('sources.index');
});

require __DIR__.'/settings.php';
