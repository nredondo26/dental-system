<?php

namespace Database\Factories;

use App\Models\ClinicalRecord;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClinicalRecordFactory extends Factory
{
    protected $model = ClinicalRecord::class;

    public function definition(): array
    {
        return [
            'has_allergies' => fake()->boolean(),
            'under_medical_treatment' => fake()->boolean(),
            'takes_medications' => fake()->boolean(),
            'has_hypertension' => fake()->boolean(),
            'has_diabetes' => fake()->boolean(),
            'has_heart_disease' => fake()->boolean(),
            'has_coagulopathy' => fake()->boolean(),
            'has_hepatitis' => fake()->boolean(),
            'has_hiv' => fake()->boolean(),
            'is_pregnant' => fake()->boolean(),
            'is_smoker' => fake()->boolean(),
            'is_alcoholic' => fake()->boolean(),
            'had_dental_surgery' => fake()->boolean(),
            'had_orthodontics' => fake()->boolean(),
            'grinds_teeth' => fake()->boolean(),
            'chief_complaint' => fake()->optional()->sentence(),
        ];
    }

    public function forClinic($clinic): static
    {
        return $this->state(fn(array $attributes) => [
            'clinic_id' => $clinic->id,
        ]);
    }
}
