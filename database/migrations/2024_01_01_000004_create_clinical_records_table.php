<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Historia clínica principal
        Schema::create('clinical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('clinic_id')->constrained()->cascadeOnDelete();

            // Antecedentes médicos
            $table->boolean('has_allergies')->default(false);
            $table->text('allergies_detail')->nullable();
            $table->boolean('under_medical_treatment')->default(false);
            $table->text('medical_treatment_detail')->nullable();
            $table->boolean('takes_medications')->default(false);
            $table->text('medications_detail')->nullable();
            $table->boolean('has_hypertension')->default(false);
            $table->boolean('has_diabetes')->default(false);
            $table->boolean('has_heart_disease')->default(false);
            $table->boolean('has_coagulopathy')->default(false);
            $table->boolean('has_hepatitis')->default(false);
            $table->boolean('has_hiv')->default(false);
            $table->boolean('is_pregnant')->default(false);
            $table->boolean('is_smoker')->default(false);
            $table->boolean('is_alcoholic')->default(false);
            $table->text('other_conditions')->nullable();

            // Antecedentes dentales
            $table->text('dental_history')->nullable();
            $table->boolean('had_dental_surgery')->default(false);
            $table->boolean('had_orthodontics')->default(false);
            $table->boolean('grinds_teeth')->default(false); // Bruxismo

            // Motivo de consulta
            $table->text('chief_complaint')->nullable();

            // Examen extraoral
            $table->text('extraoral_exam')->nullable();

            // Examen intraoral
            $table->text('intraoral_exam')->nullable();
            $table->text('gum_condition')->nullable();
            $table->text('tongue_condition')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        // Odontograma
        Schema::create('odontogram', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinical_record_id')->constrained()->cascadeOnDelete();
            $table->tinyInteger('tooth_number'); // 11-48 (FDI) o 1-32 (Universal)
            $table->json('surfaces')->nullable(); // M,D,O,V,L
            $table->string('condition')->nullable(); // caries, restauracion, extraccion, corona, etc
            $table->string('treatment')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // Radiografías / Imágenes
        Schema::create('clinical_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinical_record_id')->constrained()->cascadeOnDelete();
            $table->string('type')->default('xray'); // xray, photo, intraoral
            $table->string('path');
            $table->string('description')->nullable();
            $table->date('taken_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clinical_images');
        Schema::dropIfExists('odontogram');
        Schema::dropIfExists('clinical_records');
    }
};
