<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PatientApiController;
use App\Http\Controllers\Api\AppointmentApiController;
use App\Http\Controllers\Api\InvoiceApiController;
use App\Http\Controllers\Api\ClinicalRecordApiController;
use App\Http\Controllers\Api\ServiceApiController;
use App\Http\Controllers\Api\PrescriptionApiController;
use App\Http\Controllers\Api\MedicationApiController;
use App\Http\Controllers\Api\InventoryApiController;
use App\Http\Controllers\Api\OdontogramApiController;

Route::prefix('v1')->group(function () {

    // Public
    Route::post('/auth/login', [AuthController::class, 'login']);

    // Authenticated
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/user', [AuthController::class, 'user']);

        // Resources
        Route::apiResource('patients', PatientApiController::class);
        Route::get('doctors', [ServiceApiController::class, 'doctors']);
        Route::get('services', [ServiceApiController::class, 'index']);

        // Appointments
        Route::get('appointments', [AppointmentApiController::class, 'index']);
        Route::get('appointments/{appointment}', [AppointmentApiController::class, 'show']);
        Route::post('appointments', [AppointmentApiController::class, 'store']);
        Route::patch('appointments/{appointment}/status', [AppointmentApiController::class, 'updateStatus']);

        // Invoices
        Route::get('invoices', [InvoiceApiController::class, 'index']);
        Route::get('invoices/{invoice}', [InvoiceApiController::class, 'show']);
        Route::post('invoices', [InvoiceApiController::class, 'store']);
        Route::post('invoices/{invoice}/pay', [InvoiceApiController::class, 'pay']);

        // Clinical records
        Route::get('patients/{patient}/clinical-record', [ClinicalRecordApiController::class, 'show']);
        Route::put('patients/{patient}/clinical-record', [ClinicalRecordApiController::class, 'update']);

        // Prescriptions
        Route::get('patients/{patient}/prescriptions', [PrescriptionApiController::class, 'index']);
        Route::post('patients/{patient}/prescriptions', [PrescriptionApiController::class, 'store']);
        Route::get('patients/{patient}/prescriptions/{prescription}', [PrescriptionApiController::class, 'show']);
        Route::delete('patients/{patient}/prescriptions/{prescription}', [PrescriptionApiController::class, 'destroy']);

        // Medications
        Route::apiResource('medications', MedicationApiController::class);

        // Inventory
        Route::apiResource('inventory', InventoryApiController::class);
        Route::get('inventory/{inventory}/movements', [InventoryApiController::class, 'movements']);

        // Odontogram
        Route::get('patients/{patient}/odontogram', [OdontogramApiController::class, 'show']);
        Route::put('patients/{patient}/odontogram', [OdontogramApiController::class, 'update']);
    });
});
