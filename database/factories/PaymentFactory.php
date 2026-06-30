<?php

namespace Database\Factories;

use App\Models\Payment;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Clinic;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        $invoice = Invoice::factory()->create();
        return [
            'clinic_id'    => $invoice->clinic_id,
            'invoice_id'   => $invoice->id,
            'patient_id'   => $invoice->patient_id,
            'amount'       => fake()->randomFloat(2, 10, $invoice->total),
            'payment_date' => now(),
            'method'       => fake()->randomElement(['cash', 'card', 'transfer']),
        ];
    }
}
