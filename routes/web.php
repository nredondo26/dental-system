<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ClinicalRecordController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\TreatmentController;
use App\Http\Controllers\TreatmentPlanController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\PatientPortalController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ClinicController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\MedicationController;
use Illuminate\Support\Facades\Route;

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Password Reset
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->name('password.update');
});

// Authenticated
Route::middleware(['auth', 'set.tenant'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Patients
    Route::resource('patients', PatientController::class)->middleware('audit');

    // Clinical records (nested under patient)
    Route::prefix('patients/{patient}/clinical-record')->name('patients.clinical_record.')->group(function () {
        Route::get('/', [ClinicalRecordController::class, 'show'])->name('show');
        Route::get('/edit', [ClinicalRecordController::class, 'edit'])->name('edit');
        Route::put('/', [ClinicalRecordController::class, 'update'])->name('update');
        Route::post('/odontogram', [ClinicalRecordController::class, 'updateOdontogram'])->name('odontogram.update');
        Route::post('/images', [ClinicalRecordController::class, 'storeImage'])->name('images.store');
        Route::get('/pdf', [ClinicalRecordController::class, 'pdf'])->name('pdf');
    });

    // Appointments
    Route::get('appointments/calendar', [AppointmentController::class, 'calendar'])->name('appointments.calendar');
    Route::get('appointments/calendar-events', [AppointmentController::class, 'calendarEvents'])->name('appointments.calendar-events');
    Route::patch('appointments/{appointment}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.update-status');
    Route::resource('appointments', AppointmentController::class)->except(['edit']);

    // Treatment plans (nested under patient)
    Route::prefix('patients/{patient}/treatment-plans')->name('patients.treatment_plans.')->group(function () {
        Route::get('/', [TreatmentPlanController::class, 'index'])->name('index');
        Route::get('/create', [TreatmentPlanController::class, 'create'])->name('create');
        Route::post('/', [TreatmentPlanController::class, 'store'])->name('store');
        Route::get('/{treatmentPlan}', [TreatmentPlanController::class, 'show'])->name('show');
        Route::get('/{treatmentPlan}/edit', [TreatmentPlanController::class, 'edit'])->name('edit');
        Route::put('/{treatmentPlan}', [TreatmentPlanController::class, 'update'])->name('update');
        Route::delete('/{treatmentPlan}', [TreatmentPlanController::class, 'destroy'])->name('destroy');
        Route::get('/{treatmentPlan}/pdf', [TreatmentPlanController::class, 'pdf'])->name('pdf');
        Route::post('/{treatmentPlan}/treatments', [TreatmentPlanController::class, 'addTreatment'])->name('treatments.store');
        Route::delete('/{treatmentPlan}/treatments/{treatment}', [TreatmentPlanController::class, 'removeTreatment'])->name('treatments.destroy');
        Route::post('/{treatmentPlan}/accept', [TreatmentPlanController::class, 'acceptPlan'])->name('accept');
        Route::post('/{treatmentPlan}/reject', [TreatmentPlanController::class, 'rejectPlan'])->name('reject');
        Route::post('/{treatmentPlan}/convert-to-invoice', [TreatmentPlanController::class, 'convertToInvoice'])->name('convert-invoice');
    });

    // Prescriptions (nested under patient)
    Route::prefix('patients/{patient}/prescriptions')->name('patients.prescriptions.')->group(function () {
        Route::get('/', [PrescriptionController::class, 'index'])->name('index');
        Route::get('/create', [PrescriptionController::class, 'create'])->name('create');
        Route::post('/', [PrescriptionController::class, 'store'])->name('store');
        Route::get('/{prescription}', [PrescriptionController::class, 'show'])->name('show');
        Route::get('/{prescription}/pdf', [PrescriptionController::class, 'pdf'])->name('pdf');
        Route::delete('/{prescription}', [PrescriptionController::class, 'destroy'])->name('destroy');
    });

    // Medication search (autocomplete)
    Route::get('medications/search', [MedicationController::class, 'search'])->name('medications.search');

    // Patient Portal
    Route::prefix('portal')->name('portal.')->middleware('role:patient')->group(function () {
        Route::get('/', [PatientPortalController::class, 'dashboard'])->name('dashboard');
        Route::get('/appointments', [PatientPortalController::class, 'appointments'])->name('appointments');
        Route::get('/book', [PatientPortalController::class, 'bookForm'])->name('book');
        Route::post('/book', [PatientPortalController::class, 'bookStore'])->name('book.store');
        Route::get('/profile', [PatientPortalController::class, 'profile'])->name('profile');
        Route::post('/appointments/{appointment}/cancel', [PatientPortalController::class, 'cancelAppointment'])->name('appointments.cancel');
        Route::get('/appointments/{appointment}/reschedule', [PatientPortalController::class, 'rescheduleForm'])->name('appointments.reschedule');
        Route::put('/appointments/{appointment}/reschedule', [PatientPortalController::class, 'rescheduleUpdate'])->name('appointments.reschedule.update');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->middleware('permission:reports.view')->group(function () {
        Route::get('/', [ReportsController::class, 'index'])->name('index');
        Route::get('/export-income', [ReportsController::class, 'exportIncome'])->name('export-income');
        Route::get('/export-patients', [ReportsController::class, 'exportPatients'])->name('export-patients');
        Route::get('/account-statement', [ReportsController::class, 'accountStatement'])->name('account-statement');
        Route::get('/aging', [ReportsController::class, 'agingReport'])->name('aging');
        Route::get('/aging/pdf', [ReportsController::class, 'agingPdf'])->name('aging-pdf');
        Route::get('/doctor-productivity', [ReportsController::class, 'doctorProductivity'])->name('doctor-productivity');
        Route::get('/doctor-productivity/pdf', [ReportsController::class, 'doctorProductivityPdf'])->name('doctor-productivity-pdf');
        Route::get('/inventory-valuation', [ReportsController::class, 'inventoryValuation'])->name('inventory-valuation');
        Route::get('/inventory-valuation/pdf', [ReportsController::class, 'inventoryValuationPdf'])->name('inventory-valuation-pdf');
    });

    // Treatments
    Route::resource('treatments', TreatmentController::class)->only(['store', 'update', 'destroy']);

    // Invoices
    Route::post('invoices/{invoice}/pay', [InvoiceController::class, 'pay'])->name('invoices.pay');
    Route::get('invoices/{invoice}/pdf', [InvoiceController::class, 'pdf'])->name('invoices.pdf');
    Route::resource('invoices', InvoiceController::class)->except(['edit'])->middleware('audit');

    // Admin panel
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class)->middleware('permission:admin.users', 'audit');
        Route::resource('services', ServiceController::class);
        Route::resource('inventory', InventoryController::class);
        Route::prefix('inventory/{inventory}/movements')->name('inventory.movements.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\InventoryMovementController::class, 'index'])->name('index');
            Route::post('/', [\App\Http\Controllers\Admin\InventoryMovementController::class, 'store'])->name('store');
        });
        Route::resource('medications', MedicationController::class);
    });

    // Super-admin only
    Route::prefix('admin')->name('admin.')->middleware('role:super-admin')->group(function () {
        Route::resource('clinics', ClinicController::class);
        Route::get('clinics/{clinic}/settings', [ClinicController::class, 'settings'])->name('clinics.settings');
        Route::put('clinics/{clinic}/settings', [ClinicController::class, 'updateSettings'])->name('clinics.settings.update');
    });
});
