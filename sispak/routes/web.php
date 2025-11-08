<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ManajemenRisikoController;
use App\Http\Controllers\BasisPengetahuanController;
use App\Http\Controllers\AnalisisRisikoController;

// Route public: login dan logout
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route frontend konsultasi (akses publik)
Route::get('/', [AnalisisRisikoController::class, 'index'])->name('frontend.index');
Route::get('/analisis', [AnalisisRisikoController::class, 'analisis'])->name('frontend.analisis');
Route::post('/analisis/proses', [AnalisisRisikoController::class, 'proses'])->name('frontend.analisis.proses');
Route::get('/analisis/hasil/{analisis}', [AnalisisRisikoController::class, 'hasil'])->name('frontend.hasil');

// Route grup auth & role: prefix /dashboard, middleware auth & role:admin,pakar
Route::middleware(['auth', 'role:admin,pakar'])->prefix('dashboard')->group(function () {
    // Route dashboard utama
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
    
    // Resource faktor risiko
    Route::get('/faktor-risiko', [ManajemenRisikoController::class, 'indexFaktorRisiko'])->name('dashboard.faktor-risiko.index');
    Route::get('/faktor-risiko/create', [ManajemenRisikoController::class, 'createFaktorRisiko'])->name('dashboard.faktor-risiko.create');
    Route::post('/faktor-risiko', [ManajemenRisikoController::class, 'storeFaktorRisiko'])->name('dashboard.faktor-risiko.store');
    Route::get('/faktor-risiko/{faktorRisiko}/edit', [ManajemenRisikoController::class, 'editFaktorRisiko'])->name('dashboard.faktor-risiko.edit');
    Route::put('/faktor-risiko/{faktorRisiko}', [ManajemenRisikoController::class, 'updateFaktorRisiko'])->name('dashboard.faktor-risiko.update');
    Route::delete('/faktor-risiko/{faktorRisiko}', [ManajemenRisikoController::class, 'destroyFaktorRisiko'])->name('dashboard.faktor-risiko.destroy');

    // Resource risiko stunting
    Route::get('/risiko-stunting', [ManajemenRisikoController::class, 'indexRisikoStunting'])->name('dashboard.risiko-stunting.index');
    Route::get('/risiko-stunting/create', [ManajemenRisikoController::class, 'createRisikoStunting'])->name('dashboard.risiko-stunting.create');
    Route::post('/risiko-stunting', [ManajemenRisikoController::class, 'storeRisikoStunting'])->name('dashboard.risiko-stunting.store');
    Route::get('/risiko-stunting/{risikoStunting}/edit', [ManajemenRisikoController::class, 'editRisikoStunting'])->name('dashboard.risiko-stunting.edit');
    Route::put('/risiko-stunting/{risikoStunting}', [ManajemenRisikoController::class, 'updateRisikoStunting'])->name('dashboard.risiko-stunting.update');
    Route::delete('/risiko-stunting/{risikoStunting}', [ManajemenRisikoController::class, 'destroyRisikoStunting'])->name('dashboard.risiko-stunting.destroy');

    // Rules for risiko stunting (basis pengetahuan)
    Route::get('/risiko-stunting/{risikoStunting}/rules', [BasisPengetahuanController::class, 'index'])->name('dashboard.risiko-stunting.rules');
    Route::post('/risiko-stunting/{risikoStunting}/rules', [BasisPengetahuanController::class, 'store'])->name('dashboard.risiko-stunting.rules.store');
    Route::delete('/risiko-stunting/{risikoStunting}/rules/{faktorRisiko}', [BasisPengetahuanController::class, 'destroy'])->name('dashboard.risiko-stunting.rules.destroy');
});

// Route default
// Route::get('/', function () {
//     return view('welcome');
// });