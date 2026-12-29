<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BirthRecordController;
use App\Http\Controllers\CitizenshipCertificateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeathRecordController;
use App\Http\Controllers\TradeLicenseController;
use App\Http\Controllers\WarishCertificateController;
use Illuminate\Support\Facades\Route;


// Guest Authentication Routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'store'])
        ->name('login.store');

});


// Logout Route
Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


// Authenticated Routes
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', DashboardController::class)
        ->name('dashboard');


    // Location Dropdown Routes
    Route::get('/locations/districts/{division}', [BirthRecordController::class, 'districts'])
        ->name('locations.districts');

    Route::get('/locations/upazilas/{district}', [BirthRecordController::class, 'upazilas'])
        ->name('locations.upazilas');

    Route::get('/locations/unions/{upazila}', [BirthRecordController::class, 'unions'])
        ->name('locations.unions');


    // ==========================================
    // Birth Registration Routes
    // ==========================================

    Route::get('/births', [BirthRecordController::class, 'index'])
        ->name('births.index');

    Route::get('/births/create', [BirthRecordController::class, 'create'])
        ->name('births.create');

    Route::post('/births', [BirthRecordController::class, 'store'])
        ->name('births.store');

    Route::get('/births/{birth}/edit', [BirthRecordController::class, 'edit'])
        ->name('births.edit');

    Route::put('/births/{birth}', [BirthRecordController::class, 'update'])
        ->name('births.update');

    Route::get('/births/{birth}/certificate', [BirthRecordController::class, 'certificate'])
        ->name('births.certificate');

    Route::get('/births/{birth}/download', [BirthRecordController::class, 'download'])
        ->name('births.download');


    // ==========================================
    // Death Registration Routes
    // ==========================================

    Route::get('/deaths', [DeathRecordController::class, 'index'])
        ->name('deaths.index');

    Route::get('/deaths/create', [DeathRecordController::class, 'create'])
        ->name('deaths.create');

    Route::post('/deaths', [DeathRecordController::class, 'store'])
        ->name('deaths.store');

    Route::get('/deaths/{death}/certificate', [DeathRecordController::class, 'certificate'])
        ->name('deaths.certificate');


    // ==========================================
    // Citizenship Certificate Routes
    // Direct Registration - No Pending / Approval
    // ==========================================

    Route::prefix('citizenships')
        ->name('citizenships.')
        ->group(function () {

            // Citizenship List
            Route::get('/', [CitizenshipCertificateController::class, 'index'])
                ->name('index');

            // New Citizenship Registration
            Route::get('/create', [CitizenshipCertificateController::class, 'create'])
                ->name('create');

            Route::post('/', [CitizenshipCertificateController::class, 'store'])
                ->name('store');

            // Edit Citizenship Information
            Route::get('/{citizenship}/edit', [CitizenshipCertificateController::class, 'edit'])
                ->name('edit');

            Route::put('/{citizenship}', [CitizenshipCertificateController::class, 'update'])
                ->name('update');

            // Print Certificate
            Route::get('/{citizenship}/certificate', [CitizenshipCertificateController::class, 'certificate'])
                ->name('certificate');

            // Download Certificate PDF
            Route::get('/{citizenship}/download', [CitizenshipCertificateController::class, 'download'])
                ->name('download');

            // View Citizenship Details
            Route::get('/{citizenship}', [CitizenshipCertificateController::class, 'show'])
                ->name('show');

        });
// ==========================================
// Trade License Routes
// Direct Registration - No Pending / Approval
// ==========================================

Route::prefix('trade-licenses')
    ->name('trade-licenses.')
    ->controller(TradeLicenseController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/create', 'create')->name('create');

        Route::post('/', 'store')->name('store');

        Route::get('/{tradeLicense}/edit', 'edit')->name('edit');

        Route::put('/{tradeLicense}', 'update')->name('update');

        Route::get('/{tradeLicense}/certificate', 'certificate')
            ->name('certificate');

        Route::get('/{tradeLicense}/download', 'download')
            ->name('download');
    });
// warish certificate routes
Route::prefix('warish-certificates')
    ->name('warish-certificates.')
    ->controller(WarishCertificateController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/create', 'create')->name('create');

        Route::post('/', 'store')->name('store');

        Route::get('/{warishCertificate}/edit', 'edit')
            ->name('edit');

        Route::put('/{warishCertificate}', 'update')
            ->name('update');

        Route::get('/{warishCertificate}/certificate', 'certificate')
            ->name('certificate');

        Route::get('/{warishCertificate}/download', 'download')
            ->name('download');
    });

});


// ==========================================
// Public Certificate Verification Routes
// No Login Required
// ==========================================

// Birth Certificate Verification
Route::get('/verify/{token}', [BirthRecordController::class, 'verify'])
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('births.verify');


// Citizenship Certificate Verification
Route::get('/citizenship-verify/{token}', [CitizenshipCertificateController::class, 'verify'])
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('citizenships.verify');

// trade license verification
Route::get('/trade-license-verify/{token}', [
    TradeLicenseController::class,
    'verify'
])
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('trade-licenses.verify');

// Warish Certificate Verification
Route::get('/warish-verify/{token}', [
    WarishCertificateController::class,
    'verify'
])
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('warish-certificates.verify');