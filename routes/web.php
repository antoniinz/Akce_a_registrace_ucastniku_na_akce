<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

// Veřejná část
Route::get('/', [EventController::class, 'index'])->name('events.index');
Route::get('/akce/{event}', [EventController::class, 'show'])->name('events.show');
Route::post('/akce/{event}/registrace', [RegistrationController::class, 'store'])->name('events.register');

// Správa akcí (CRUD). POZOR: bez autentizace – před nasazením doplňte middleware 'auth'.
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('events', Admin\EventController::class);
});
