<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use App\Models\Patient;
use App\Models\Clinic;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Invoice $invoice;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesSeeder::class);

        $clinic = Clinic::factory()->create();
        $this->user = User::factory()->create(['clinic_id' => $clinic->id]);
        $this->user->assignRole('admin');
        $patient = Patient::factory()->create(['clinic_id' => $clinic->id]);

        $this->invoice = Invoice::factory()->create([
            'clinic_id'  => $clinic->id,
            'patient_id' => $patient->id,
            'total'      => 500,
            'status'     => 'sent',
        ]);
    }

    public function test_can_register_payment()
    {
        $response = $this->actingAs($this->user)->post(route('invoices.pay', $this->invoice), [
            'amount'       => 500,
            'payment_date' => now()->format('Y-m-d'),
            'method'       => 'cash',
        ]);

        $response->assertRedirect();
        $this->assertEquals('paid', $this->invoice->fresh()->status);
    }

    public function test_partial_payment_updates_status()
    {
        $response = $this->actingAs($this->user)->post(route('invoices.pay', $this->invoice), [
            'amount'       => 200,
            'payment_date' => now()->format('Y-m-d'),
            'method'       => 'cash',
        ]);

        $response->assertRedirect();
        $this->assertEquals('partial', $this->invoice->fresh()->status);
    }

    public function test_payment_methods_are_valid()
    {
        $this->actingAs($this->user)->post(route('invoices.pay', $this->invoice), [
            'amount'       => 100,
            'payment_date' => now()->format('Y-m-d'),
            'method'       => 'invalid',
        ])->assertSessionHasErrors('method');
    }
}
