<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Patients
        Schema::table('patients', function (Blueprint $table) {
            $table->index('email');
            $table->index('code');
            $table->index('phone');
            $table->index(['clinic_id', 'active']);
            $table->index(['clinic_id', 'code']);
        });

        // Appointments
        Schema::table('appointments', function (Blueprint $table) {
            $table->index('status');
            $table->index(['clinic_id', 'status']);
            $table->index(['patient_id', 'clinic_id']);
            $table->index(['patient_id', 'start_at']);
        });

        // Invoices
        Schema::table('invoices', function (Blueprint $table) {
            $table->index('status');
            $table->index(['clinic_id', 'status']);
            $table->index(['patient_id', 'clinic_id']);
        });

        // Payments
        Schema::table('payments', function (Blueprint $table) {
            $table->index('method');
            $table->index(['invoice_id', 'payment_date']);
            $table->index(['patient_id', 'payment_date']);
            $table->index(['clinic_id', 'payment_date', 'method']);
        });

        // Treatment plans
        Schema::table('treatment_plans', function (Blueprint $table) {
            $table->index('status');
            $table->index(['clinic_id', 'status']);
            $table->index(['patient_id', 'clinic_id']);
            $table->index(['patient_id', 'created_at']);
        });

        // Treatments
        Schema::table('treatments', function (Blueprint $table) {
            $table->index('status');
            $table->index(['clinic_id', 'status']);
            $table->index(['patient_id', 'clinic_id']);
            $table->index(['clinic_id', 'performed_at']);
            $table->index(['appointment_id', 'service_id']);
        });

        // Clinical records
        Schema::table('clinical_records', function (Blueprint $table) {
            $table->index(['patient_id', 'clinic_id']);
            $table->index(['clinic_id', 'created_at']);
        });

        // Odontogram
        Schema::table('odontogram', function (Blueprint $table) {
            $table->index(['clinical_record_id', 'tooth_number']);
        });

        // Clinical images
        Schema::table('clinical_images', function (Blueprint $table) {
            $table->index(['clinical_record_id', 'type']);
        });

        // Prescriptions
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->index(['patient_id', 'clinic_id']);
            $table->index(['patient_id', 'prescribed_at']);
            $table->index(['clinic_id', 'prescribed_at']);
            $table->index(['doctor_id', 'prescribed_at']);
        });

        // Services
        Schema::table('services', function (Blueprint $table) {
            $table->index(['clinic_id', 'name']);
            $table->index(['clinic_id', 'category']);
            $table->index(['clinic_id', 'active']);
        });

        // Medications
        Schema::table('medications', function (Blueprint $table) {
            $table->index('name');
            $table->index(['clinic_id', 'name']);
            $table->index(['clinic_id', 'category']);
            $table->index(['clinic_id', 'active']);
        });

        // Inventory
        Schema::table('inventory_items', function (Blueprint $table) {
            $table->index(['clinic_id', 'name']);
            $table->index(['clinic_id', 'category']);
            $table->index(['clinic_id', 'active']);
            $table->index(['clinic_id', 'expiry_date']);
        });

        // Notifications
        Schema::table('notifications', function (Blueprint $table) {
            $table->index(['notifiable_id', 'notifiable_type', 'read_at']);
        });
    }

    public function down(): void
    {
        // We intentionally don't provide a down() to avoid accidental data loss.
        // If you need to roll back, do so manually per database platform.
    }
};
