<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Clinic;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        $clinic = Clinic::factory()->create();
        $patient = Patient::factory()->create(['clinic_id' => $clinic->id]);
        return [
            'clinic_id'      => $clinic->id,
            'patient_id'     => $patient->id,
            'invoice_number' => Invoice::generateNumber($clinic->id),
            'issue_date'     => now(),
            'due_date'       => now()->addDays(30),
            'subtotal'       => 100,
            'tax_rate'       => 16,
            'tax_amount'     => 16,
            'discount'       => 0,
            'total'          => 116,
            'paid_amount'    => 0,
            'status'         => 'sent',
        ];
    }
}
