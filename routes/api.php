<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GraphController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\TriageController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| All API routes are versioned and follow RESTful conventions.
| Frontend JS communicates with these endpoints via fetch().
|--------------------------------------------------------------------------
*/

// ── Hospitals ──────────────────────────────────────────────────────────
Route::get('/hospitals',         [HospitalController::class, 'index']);
Route::get('/hospitals/{hospital}', [HospitalController::class, 'show']);
Route::put('/hospitals/{hospital}/beds', [HospitalController::class, 'updateBeds']);
Route::get('/nearby',            [\App\Http\Controllers\NearbyHospitalController::class, 'index']);
Route::get('/emergency',         [HospitalController::class, 'emergency']);

// ── Doctors ────────────────────────────────────────────────────────────
Route::get('/doctors',           [DoctorController::class, 'index']);
Route::get('/doctors/{doctor}',  [DoctorController::class, 'show']);

// ── Appointments ───────────────────────────────────────────────────────
Route::get('/appointments',      [AppointmentController::class, 'index']);
Route::post('/appointments',     [AppointmentController::class, 'store']);
Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy']);

// ── Triage Queue ───────────────────────────────────────────────────────
Route::get('/triage',            [TriageController::class, 'index']);
Route::post('/triage',           [TriageController::class, 'store']);
Route::post('/triage/process',   [TriageController::class, 'process']);
Route::delete('/triage/{triagePatient}', [TriageController::class, 'destroy']);

// ── Routing Graph ──────────────────────────────────────────────────────
Route::get('/graph',             [GraphController::class, 'index']);

// ── Drug Alerts ────────────────────────────────────────────────────────
Route::get('/alerts',            [AlertController::class, 'index']);

// ── SOS / Contact ──────────────────────────────────────────────────────
Route::post('/sos-alert',        [ContactController::class, 'sosAlert']);

// ── Auth User ──────────────────────────────────────────────────────────
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
