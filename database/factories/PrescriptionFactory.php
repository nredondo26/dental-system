<?php

namespace Database\Factories;

use App\Models\Prescription;
use App\Models\Patient;
use App\Models\User;
use App\Models\Clinic;
use Illuminate\Database\Eloquent\Factories\Factory;

class PrescriptionFactory extends Factory
{
    protected $model = Prescription::class;

    public function definition(): array
    {
        $clinic = Clinic::factory()->create();
        $patient = Patient::factory()->create(['clinic_id' => $clinic->id]);
        $doctor = User::factory()->create(['clinic_id' => $clinic->id]);
        return [
            'clinic_id'     => $clinic->id,
            'patient_id'    => $patient->id,
            'doctor_id'     => $doctor->id,
            'prescribed_at' => now(),
            'diagnosis'     => fake()->sentence(),
            'notes'         => fake()->optional()->text(),
        ];
    }
}
