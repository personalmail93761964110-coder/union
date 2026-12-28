<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BirthRecordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeathRecordController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/', DashboardController::class)->name('dashboard');

    // Location Dropdown Routes
    Route::get('/locations/districts/{division}', [BirthRecordController::class, 'districts'])
        ->name('locations.districts');

    Route::get('/locations/upazilas/{district}', [BirthRecordController::class, 'upazilas'])
        ->name('locations.upazilas');

    Route::get('/locations/unions/{upazila}', [BirthRecordController::class, 'unions'])
        ->name('locations.unions');


    // Birth Registration Routes
    Route::get('/births', [BirthRecordController::class, 'index'])
        ->name('births.index');

    Route::get('/births/create', [BirthRecordController::class, 'create'])
        ->name('births.create');

    Route::post('/births', [BirthRecordController::class, 'store'])
        ->name('births.store');

    // Edit Birth Record
    Route::get('/births/{birth}/edit', [BirthRecordController::class, 'edit'])
        ->name('births.edit');

    // Update Birth Record
    Route::put('/births/{birth}', [BirthRecordController::class, 'update'])
        ->name('births.update');

    // Print Birth Certificate
    Route::get('/births/{birth}/certificate', [BirthRecordController::class, 'certificate'])
        ->name('births.certificate');

    // Download Birth Certificate PDF
    Route::get('/births/{birth}/download', [BirthRecordController::class, 'download'])
        ->name('births.download');


    // Death Registration Routes
    Route::get('/deaths', [DeathRecordController::class, 'index'])
        ->name('deaths.index');

    Route::get('/deaths/create', [DeathRecordController::class, 'create'])
        ->name('deaths.create');

    Route::post('/deaths', [DeathRecordController::class, 'store'])
        ->name('deaths.store');

    Route::get('/deaths/{death}/certificate', [DeathRecordController::class, 'certificate'])
        ->name('deaths.certificate');

});


// Public Birth Certificate Verification
Route::get('/verify/{token}', [BirthRecordController::class, 'verify'])
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('births.verify');