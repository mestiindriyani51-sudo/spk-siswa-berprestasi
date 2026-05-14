<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\NilaiController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\EkstrakurikulerController;
use App\Http\Controllers\SPKController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

// DASHBOARD
Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| IMPORT SISWA
|--------------------------------------------------------------------------
*/

Route::post('/siswa/import', [SiswaController::class, 'import'])
    ->name('siswa.import');

/*
|--------------------------------------------------------------------------
| RESOURCE
|--------------------------------------------------------------------------
*/

Route::resource('siswa', SiswaController::class);

Route::resource('nilai', NilaiController::class);

Route::resource('kriteria', KriteriaController::class);

Route::resource('ekskul', EkstrakurikulerController::class);

/*
|--------------------------------------------------------------------------
| SPK
|--------------------------------------------------------------------------
*/

Route::get('/spk', [SPKController::class, 'index'])
    ->name('spk.index');

Route::get('/spk/pdf', [SPKController::class, 'pdf'])
    ->name('spk.pdf');

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', function () {

    Auth::logout();

    request()->session()->invalidate();

    request()->session()->regenerateToken();

    return redirect('/');

})->name('logout');