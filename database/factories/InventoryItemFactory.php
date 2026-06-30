<?php

namespace Database\Factories;

use App\Models\InventoryItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryItemFactory extends Factory
{
    protected $model = InventoryItem::class;

    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'category' => fake()->randomElement(['Consumibles', 'Instrumentos', 'Medicamentos', 'Equipo']),
            'unit' => fake()->randomElement(['pza', 'ml', 'g', 'caja', 'botella']),
            'stock' => fake()->numberBetween(0, 100),
            'min_stock' => fake()->numberBetween(1, 10),
            'unit_cost' => fake()->randomFloat(2, 1, 1000),
            'supplier' => fake()->company(),
            'expiry_date' => fake()->optional()->date('Y-m-d', '+2 years'),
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
