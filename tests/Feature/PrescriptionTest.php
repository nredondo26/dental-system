<?php

namespace Tests\Feature;

use App\Models\Prescription;
use App\Models\User;
use App\Models\Patient;
use App\Models\Clinic;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrescriptionTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Patient $patient;
    private User $doctor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesSeeder::class);

        $clinic = Clinic::factory()->create();
        $this->user = User::factory()->create(['clinic_id' => $clinic->id]);
        $this->user->assignRole('admin');
        $this->patient = Patient::factory()->create(['clinic_id' => $clinic->id]);
        $this->doctor = User::factory()->create(['clinic_id' => $clinic->id]);
        $this->doctor->assignRole('doctor');
    }

    public function test_can_create_prescription()
    {
        $response = $this->actingAs($this->user)->post(
            route('patients.prescriptions.store', $this->patient),
            [
                'doctor_id'     => $this->doctor->id,
                'prescribed_at' => now()->format('Y-m-d'),
                'diagnosis'     => 'Infección',
                'items'         => [
                    [
                        'medication' => 'Amoxicilina',
                        'dosage'     => '500mg',
                        'frequency'  => 'C/8h',
                        'duration'   => '7 días',
                    ],
                ],
            ]
        );

        $response->assertRedirect();
        $this->assertDatabaseHas('prescriptions', ['diagnosis' => 'Infección']);
    }

    public function test_prescription_requires_at_least_one_item()
    {
        $response = $this->actingAs($this->user)->post(
            route('patients.prescriptions.store', $this->patient),
            [
                'doctor_id'     => $this->doctor->id,
                'prescribed_at' => now()->format('Y-m-d'),
                'items'         => [],
            ]
        );

        $response->assertSessionHasErrors('items');
    }

    public function test_can_generate_prescription_pdf()
    {
        $prescription = Prescription::factory()->create([
            'clinic_id'  => $this->user->clinic_id,
            'patient_id' => $this->patient->id,
        ]);
        $prescription->items()->create([
            'medication' => 'Test',
            'dosage'     => '1',
            'frequency'  => 'daily',
            'duration'   => '7d',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('patients.prescriptions.pdf', [$this->patient, $prescription]));

        $response->assertOk();
        $this->assertEquals('application/pdf', $response->headers->get('Content-Type'));
    }
}
