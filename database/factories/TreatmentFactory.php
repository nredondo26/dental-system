<?php

namespace Database\Factories;

use App\Models\Treatment;
use App\Models\Patient;
use App\Models\User;
use App\Models\Clinic;
use Illuminate\Database\Eloquent\Factories\Factory;

class TreatmentFactory extends Factory
{
    protected $model = Treatment::class;

    public function definition(): array
    {
        $clinic = Clinic::factory()->create();
        $patient = Patient::factory()->create(['clinic_id' => $clinic->id]);
        $doctor = User::factory()->create(['clinic_id' => $clinic->id]);
        return [
            'clinic_id'    => $clinic->id,
            'patient_id'   => $patient->id,
            'doctor_id'    => $doctor->id,
            'name'         => fake()->word(),
            'price'        => fake()->randomFloat(2, 50, 500),
            'discount'     => 0,
            'performed_at' => now(),
            'status'       => 'completed',
        ];
    }
}
