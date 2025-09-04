<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin.auth');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/hospital', [HospitalController::class, 'index'])->name('admin.hospital.index');
    Route::get('/hospital-list', [HospitalController::class, 'getHospitals'])->name('admin.hospital.list');
    Route::post('/hospital', [HospitalController::class, 'store'])->name('admin.hospital.store');
    Route::put('/hospital/{id}', [HospitalController::class, 'update'])->name('admin.hospital.update');
    Route::delete('/hospital/{id}', [HospitalController::class, 'destroy'])->name('admin.hospital.delete');
    
    Route::get('/patient', [PatientController::class, 'index'])->name('admin.patient.index');
    Route::post('/patient', [PatientController::class, 'store'])->name('admin.patient.store');
    Route::put('/patient/{id}', [PatientController::class, 'update'])->name('admin.patient.update');
    Route::delete('/patient/{id}', [PatientController::class, 'destroy'])->name('admin.patient.delete');
});
