<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\PatientController;

Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.submit');
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/hospital', [HospitalController::class, 'index'])->name('hospital.index');
    Route::post('/hospital/store', [HospitalController::class, 'store'])->name('hospital.store');
    Route::post('/hospital/update', [HospitalController::class, 'update'])->name('hospital.update');
    Route::post('/hospital/delete', [HospitalController::class, 'destroy'])->name('hospital.destroy');

    Route::get('/patient', [PatientController::class, 'index'])->name('patient.index');
    Route::post('/patient/store', [PatientController::class, 'store'])->name('patient.store');
    Route::post('/patient/update', [PatientController::class, 'update'])->name('patient.update');
    Route::post('/patient/delete', [PatientController::class, 'destroy'])->name('patient.destroy');

    Route::get('/patient/filter/{rs_id}', [PatientController::class, 'filter'])->name('patient.filter');
});
