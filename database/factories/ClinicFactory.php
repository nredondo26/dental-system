<?php

namespace Database\Factories;

use App\Models\Clinic;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ClinicFactory extends Factory
{
    protected $model = Clinic::class;

    public function definition(): array
    {
        $name = fake()->company();
        return [
            'name' => $name,
            'slug' => Str::slug($name) . '-' . fake()->unique()->randomNumber(4),
            'rfc' => fake()->regexify('[A-ZÑ&]{3,4}[0-9]{6}[A-Z0-9]{3}'),
            'address' => fake()->address(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->companyEmail(),
            'currency' => 'MXN',
            'timezone' => 'America/Mexico_City',
            'locale' => 'es',
            'active' => true,
        ];
    }
}
