<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        return [
            'category' => fake()->randomElement(['Preventivo', 'Restaurativo', 'Ortodoncia', 'Endodoncia', 'Cirugía']),
            'name' => fake()->words(3, true),
            'description' => fake()->optional()->sentence(),
            'price' => fake()->randomFloat(2, 100, 5000),
            'duration_minutes' => fake()->randomElement([15, 30, 45, 60]),
            'color' => fake()->hexColor(),
            'active' => true,
        ];
    }

    public function forClinic($clinic): static
    {
        return $this->state(fn(array $attributes) => [
            'clinic_id' => $clinic->id,
        ]);
    }
}
