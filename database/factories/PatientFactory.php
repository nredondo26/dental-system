<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    protected $model = Patient::class;

    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'birth_date' => fake()->date('Y-m-d', '2005-12-31'),
            'gender' => fake()->randomElement(['male', 'female', 'other']),
            'blood_type' => fake()->randomElement(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']),
            'address' => fake()->address(),
            'city' => fake()->city(),
            'state' => fake()->state(),
            'active' => true,
        ];
    }

    public function forClinic($clinic): static
    {
        return $this->state(fn(array $attributes) => [
            'clinic_id' => $clinic->id,
            'code' => Patient::generateCode($clinic->id),
        ]);
    }
}
