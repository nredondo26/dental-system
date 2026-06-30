<?php

namespace Tests\Unit;

use App\Models\Appointment;
use App\Models\ClinicalRecord;
use App\Models\Clinic;
use App\Models\Invoice;
use App\Models\InventoryItem;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Treatment;
use App\Models\TreatmentPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelsTest extends TestCase
{
    use RefreshDatabase;

    private ?Clinic $clinic;

    protected function setUp(): void
    {
        parent::setUp();
        $this->clinic = Clinic::factory()->create();
    }

    public function test_user_has_relations()
    {
        $user = User::factory()->create(['clinic_id' => $this->clinic->id]);
        $this->assertNotNull($user->clinic);
    }

    public function test_patient_has_full_name()
    {
        $patient = Patient::factory()->forClinic($this->clinic)->create([
            'first_name' => 'Juan',
            'last_name'  => 'Pérez',
        ]);
        $this->assertEquals('Juan Pérez', $patient->full_name);
    }

    public function test_inventory_item_low_stock()
    {
        $item = InventoryItem::factory()->forClinic($this->clinic)->create(['stock' => 2, 'min_stock' => 5]);
        $this->assertTrue($item->isLowStock());

        $item->update(['stock' => 10]);
        $this->assertFalse($item->isLowStock());
    }

    public function test_treatment_total_accessor()
    {
        $treatment = Treatment::factory()->create(['clinic_id' => $this->clinic->id, 'price' => 100, 'discount' => 20]);
        $this->assertEquals(80, $treatment->total);
    }

    public function test_invoice_balance()
    {
        $patient = Patient::factory()->forClinic($this->clinic)->create();
        $invoice = Invoice::factory()->create(['clinic_id' => $this->clinic->id, 'patient_id' => $patient->id, 'total' => 500, 'paid_amount' => 200]);
        $this->assertEquals(300, $invoice->balance);
    }

    public function test_invoice_generate_number()
    {
        $patient = Patient::factory()->forClinic($this->clinic)->create();
        $invoice = Invoice::factory()->create(['clinic_id' => $this->clinic->id, 'patient_id' => $patient->id]);
        $number = Invoice::generateNumber($invoice->clinic_id);
        $this->assertStringStartsWith('INV-', $number);
    }

    public function test_prescription_has_items()
    {
        $patient = Patient::factory()->forClinic($this->clinic)->create();
        $prescription = Prescription::factory()->create(['clinic_id' => $this->clinic->id, 'patient_id' => $patient->id]);
        $prescription->items()->create([
            'medication' => 'Amoxicilina',
            'dosage'     => '500mg',
            'frequency'  => 'C/8h',
            'duration'   => '7 días',
        ]);
        $this->assertEquals(1, $prescription->items()->count());
    }

    public function test_treatment_plan_has_treatments()
    {
        $patient = Patient::factory()->forClinic($this->clinic)->create();
        $plan = TreatmentPlan::factory()->create(['clinic_id' => $this->clinic->id, 'patient_id' => $patient->id]);
        $treatment = Treatment::factory()->create(['clinic_id' => $this->clinic->id, 'treatment_plan_id' => $plan->id]);
        $this->assertTrue($plan->treatments->contains($treatment));
    }

    public function test_clinical_record_belongs_to_patient()
    {
        $patient = Patient::factory()->forClinic($this->clinic)->create();
        $record = ClinicalRecord::factory()->create(['clinic_id' => $this->clinic->id, 'patient_id' => $patient->id]);
        $this->assertEquals($patient->id, $record->patient->id);
    }
}
