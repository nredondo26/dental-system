<?php

namespace Database\Factories;

use App\Models\TreatmentPlan;
use App\Models\Patient;
use App\Models\User;
use App\Models\Clinic;
use Illuminate\Database\Eloquent\Factories\Factory;

class TreatmentPlanFactory extends Factory
{
    protected $model = TreatmentPlan::class;

    public function definition(): array
    {
        $clinic = Clinic::factory()->create();
        $patient = Patient::factory()->create(['clinic_id' => $clinic->id]);
        $doctor = User::factory()->create(['clinic_id' => $clinic->id]);
        return [
            'clinic_id'  => $clinic->id,
            'patient_id' => $patient->id,
            'doctor_id'  => $doctor->id,
            'title'      => fake()->sentence(3),
            'description' => fake()->optional()->text(),
            'start_date' => now(),
            'status'     => 'draft',
            'total'      => 0,
        ];
    }
}
