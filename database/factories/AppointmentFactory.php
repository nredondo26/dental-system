<?php

namespace Database\Factories;

use App\Models\Appointment;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    public function definition(): array
    {
        $start = fake()->dateTimeBetween('now', '+1 month');
        $end = (clone $start)->modify('+30 minutes');

        return [
            'start_at' => $start,
            'end_at' => $end,
            'title' => fake()->sentence(3),
            'notes' => fake()->optional()->sentence(),
            'reason' => fake()->optional()->sentence(),
            'color' => fake()->optional()->hexColor(),
            'status' => 'scheduled',
        ];
    }

    public function forClinic($clinic): static
    {
        return $this->state(fn(array $attributes) => [
            'clinic_id' => $clinic->id,
        ]);
    }
}
