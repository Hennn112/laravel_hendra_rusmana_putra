<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authProcess'])->name('authProcess');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [PatientController::class, 'index'])->name('index');
    Route::prefix('patient/')->name('patient.')->group(function () {
        Route::get('/', [PatientController::class, 'index'])->name('index');
        Route::get('filter', [PatientController::class, 'filter'])->name('filter');
        Route::get('form/{id?}', [PatientController::class, 'formOption'])->name('form');
        Route::post('/', [PatientController::class, 'store'])->name('store');
        Route::put('{patient}',[PatientController::class,'update'])->name('update');
        Route::delete('{patient}', [PatientController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('hospital/')->name('hospital.')->group(function () {
        Route::get('/', [HospitalController::class,'index'])->name('index');
        Route::get('form/{id?}', [HospitalController::class, 'formOption'])->name('form');
        Route::post('/', [HospitalController::class, 'store'])->name('store');
        Route::put('{hospital}',[HospitalController::class,'update'])->name('update');
        Route::delete('{hospital}', [HospitalController::class, 'destroy'])->name('destroy');
    });

    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});
