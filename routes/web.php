<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DiagnosisController;
use App\Http\Controllers\KnowledgeBaseController;
use App\Http\Controllers\DiseaseController;
use App\Http\Controllers\SymptomController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return redirect()->route('diagnosis.index');
});

// Auth routes
Route::get('/login',   [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login',  [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Routes yang butuh login
Route::middleware(['auth'])->group(function () {

    // Diagnosa — semua user
    Route::get('/diagnosis',         [DiagnosisController::class, 'index'])->name('diagnosis.index');
    Route::post('/diagnosis',        [DiagnosisController::class, 'store'])->name('diagnosis.store');
    Route::get('/diagnosis/{id}',    [DiagnosisController::class, 'show'])->name('diagnosis.show');
    Route::delete('/diagnosis/{id}', [DiagnosisController::class, 'destroy'])->name('diagnosis.destroy');
    Route::get('/riwayat',           [DiagnosisController::class, 'riwayat'])->name('diagnosis.riwayat');

    // Admin only
    Route::middleware(['admin'])->group(function () {

        Route::get('/knowledge-base',                     [KnowledgeBaseController::class, 'index'])->name('kb.index');
        Route::put('/knowledge-base/{disease}/{symptom}', [KnowledgeBaseController::class, 'update'])->name('kb.update');

        Route::get('/penyakit',           [DiseaseController::class, 'index'])->name('disease.index');
        Route::get('/penyakit/create',    [DiseaseController::class, 'create'])->name('disease.create');
        Route::post('/penyakit',          [DiseaseController::class, 'store'])->name('disease.store');
        Route::get('/penyakit/{id}/edit', [DiseaseController::class, 'edit'])->name('disease.edit');
        Route::put('/penyakit/{id}',      [DiseaseController::class, 'update'])->name('disease.update');
        Route::delete('/penyakit/{id}',   [DiseaseController::class, 'destroy'])->name('disease.destroy');

        Route::get('/gejala',             [SymptomController::class, 'index'])->name('symptom.index');
        Route::get('/gejala/create',      [SymptomController::class, 'create'])->name('symptom.create');
        Route::post('/gejala',            [SymptomController::class, 'store'])->name('symptom.store');
        Route::get('/gejala/{id}/edit',   [SymptomController::class, 'edit'])->name('symptom.edit');
        Route::put('/gejala/{id}',        [SymptomController::class, 'update'])->name('symptom.update');
        Route::delete('/gejala/{id}',     [SymptomController::class, 'destroy'])->name('symptom.destroy');

        Route::get('/pengguna',           [UserController::class, 'index'])->name('user.index');
        Route::get('/pengguna/create',    [UserController::class, 'create'])->name('user.create');
        Route::post('/pengguna',          [UserController::class, 'store'])->name('user.store');
        Route::get('/pengguna/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
        Route::put('/pengguna/{id}',      [UserController::class, 'update'])->name('user.update');
        Route::delete('/pengguna/{id}',   [UserController::class, 'destroy'])->name('user.destroy');
    });
});