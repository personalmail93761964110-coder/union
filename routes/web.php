<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BirthRecordController;
use App\Http\Controllers\CitizenshipCertificateController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeathRecordController;
use App\Http\Controllers\TradeLicenseController;
use App\Http\Controllers\WarishCertificateController;
use App\Http\Controllers\CharacterCertificateController;
use App\Http\Controllers\UnmarriedCertificateController;
use Illuminate\Support\Facades\Route;


// ==========================================
// PUBLIC HOMEPAGE
// ==========================================

Route::view('/', 'welcome')->name('home');


// ==========================================
// GUEST AUTHENTICATION ROUTES
// ==========================================

// Guest Routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'store'])
        ->name('login.store');

});


// ==========================================
// LOGOUT
// ==========================================

Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// AUTHENTICATED ADMIN ROUTES
// ==========================================

// Protected Admin Routes
Route::middleware(['auth', 'prevent.back'])->group(function () {

    // Dashboard
    Route::get('/dashboard', DashboardController::class)
        ->name('dashboard');


    // ======================================
    // LOCATION DROPDOWN ROUTES
    // ======================================

    Route::get('/locations/districts/{division}', [BirthRecordController::class, 'districts'])
        ->name('locations.districts');

    Route::get('/locations/upazilas/{district}', [BirthRecordController::class, 'upazilas'])
        ->name('locations.upazilas');

    Route::get('/locations/unions/{upazila}', [BirthRecordController::class, 'unions'])
        ->name('locations.unions');


    // ======================================
    // BIRTH REGISTRATION
    // ======================================

    Route::prefix('births')
        ->name('births.')
        ->controller(BirthRecordController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/create', 'create')->name('create');

            Route::post('/', 'store')->name('store');

            Route::get('/{birth}/edit', 'edit')->name('edit');

            Route::put('/{birth}', 'update')->name('update');

            Route::get('/{birth}/certificate', 'certificate')->name('certificate');

            Route::get('/{birth}/download', 'download')->name('download');
        });


    // ======================================
    // DEATH REGISTRATION
    // ======================================

    Route::prefix('deaths')
        ->name('deaths.')
        ->controller(DeathRecordController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/create', 'create')->name('create');

            Route::post('/', 'store')->name('store');

            Route::get('/{death}/certificate', 'certificate')->name('certificate');
        });


    // ======================================
    // CITIZENSHIP CERTIFICATE
    // ======================================

    Route::prefix('citizenships')
        ->name('citizenships.')
        ->controller(CitizenshipCertificateController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/create', 'create')->name('create');

            Route::post('/', 'store')->name('store');

            Route::get('/{citizenship}/edit', 'edit')->name('edit');

            Route::put('/{citizenship}', 'update')->name('update');

            Route::get('/{citizenship}/certificate', 'certificate')->name('certificate');

            Route::get('/{citizenship}/download', 'download')->name('download');

            Route::get('/{citizenship}', 'show')->name('show');
        });


    // ======================================
    // TRADE LICENSE
    // ======================================

    Route::prefix('trade-licenses')
        ->name('trade-licenses.')
        ->controller(TradeLicenseController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/create', 'create')->name('create');

            Route::post('/', 'store')->name('store');

            Route::get('/{tradeLicense}/edit', 'edit')->name('edit');

            Route::put('/{tradeLicense}', 'update')->name('update');

            Route::get('/{tradeLicense}/certificate', 'certificate')->name('certificate');

            Route::get('/{tradeLicense}/download', 'download')->name('download');
        });


    // ======================================
    // WARISH CERTIFICATE
    // ======================================

    Route::prefix('warish-certificates')
        ->name('warish-certificates.')
        ->controller(WarishCertificateController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/create', 'create')->name('create');

            Route::post('/', 'store')->name('store');

            Route::get('/{warishCertificate}/edit', 'edit')->name('edit');

            Route::put('/{warishCertificate}', 'update')->name('update');

            Route::get('/{warishCertificate}/certificate', 'certificate')->name('certificate');

            Route::get('/{warishCertificate}/download', 'download')->name('download');
        });


    // ======================================
    // CHARACTER CERTIFICATE
    // ======================================

   Route::prefix('character-certificates')
    ->name('character-certificates.')
    ->controller(CharacterCertificateController::class)
    ->group(function () {

        Route::get('/', 'index')->name('index');

        Route::get('/create', 'create')->name('create');

        Route::post('/', 'store')->name('store');

        Route::get('/{characterCertificate}/edit', 'edit')
            ->name('edit');

        Route::put('/{characterCertificate}', 'update')
            ->name('update');

        Route::get('/{characterCertificate}/certificate', 'certificate')
            ->name('certificate');

        Route::get('/{characterCertificate}/download', 'download')
            ->name('download');
    });


    // ======================================
    // UNMARRIED CERTIFICATE
    // ======================================

    Route::prefix('unmarried-certificates')
        ->name('unmarried-certificates.')
        ->controller(UnmarriedCertificateController::class)
        ->group(function () {

            Route::get('/', 'index')->name('index');

            Route::get('/create', 'create')->name('create');

            Route::post('/', 'store')->name('store');

            Route::get('/{unmarriedCertificate}/edit', 'edit')->name('edit');

            Route::put('/{unmarriedCertificate}', 'update')->name('update');

            Route::get('/{unmarriedCertificate}/certificate', 'certificate')->name('certificate');

            Route::get('/{unmarriedCertificate}/download', 'download')->name('download');
        });

});


// ==========================================
// PUBLIC CERTIFICATE VERIFICATION
// NO LOGIN REQUIRED
// ==========================================


// Birth Verification
Route::get('/verify/{token}', [BirthRecordController::class, 'verify'])
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('births.verify');


// Citizenship Verification
Route::get('/citizenship-verify/{token}', [CitizenshipCertificateController::class, 'verify'])
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('citizenships.verify');


// Trade License Verification
Route::get('/trade-license-verify/{token}', [TradeLicenseController::class, 'verify'])
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('trade-licenses.verify');


// Warish Verification
Route::get('/warish-verify/{token}', [WarishCertificateController::class, 'verify'])
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('warish-certificates.verify');


// Character Verification
Route::get('/character-verify/{token}', [CharacterCertificateController::class, 'verify'])
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('character-certificates.verify');


// Unmarried Verification
Route::get('/unmarried-verify/{token}', [UnmarriedCertificateController::class, 'verify'])
    ->where('token', '[A-Za-z0-9]{64}')
    ->name('unmarried-certificates.verify');