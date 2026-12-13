<?php

use App\Http\Controllers\DeparturesController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\NearbyController;
use App\Http\Controllers\PlaceController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TripController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SearchController::class, 'index'])->name('search');
Route::get('/places', PlaceController::class)->middleware('throttle:places')->name('places');
Route::get('/trip', [TripController::class, 'search'])->middleware('throttle:trips')->name('trip.search');
Route::get('/departures/{stopId}', [DeparturesController::class, 'show'])
    ->where('stopId', '[^/]+')
    ->name('departures.show');
Route::get('/nearby', [NearbyController::class, 'show'])->name('nearby');
Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
Route::get('/locale/{locale}', LocaleController::class)->name('locale.switch');

/*
 * Offline fallback page served by the service worker when the network is
 * unreachable. It uses the regular layout so the shell stays recognizable.
 */
Route::view('/offline', 'offline')->name('offline');
