<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::prefix('admin')->middleware(['auth'])->group(function() {
    Route::resource('proizvodi', App\Http\Controllers\Admin\ProizvodController::class)
        ->parameters(['proizvodi' => 'proizvod']);
});



