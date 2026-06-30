<?php

namespace Tests\Feature;

use App\Models\Clinic;
use App\Models\ClinicalRecord;
use App\Models\Odontogram;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OdontogramTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesSeeder::class);
    }

    private function createAuthenticatedUser(string $role = 'admin'): array
    {
        $clinic = Clinic::factory()->create();
        $user = User::factory()->forClinic($clinic)->create();
        $user->assignRole($role);
        app()->instance('clinic', $clinic);
        config(['app.clinic_id' => $clinic->id]);

        return [$clinic, $user];
    }

    public function test_save_odontogram_creates_record_if_not_exists(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();

        $this->assertNull($patient->clinicalRecord);

        $response = $this->actingAs($user)->post(
            route('patients.clinical_record.odontogram.update', $patient),
            [
                'teeth' => [
                    [
                        'tooth_number' => 11,
                        'condition' => 'caries',
                        'treatment' => 'empaste',
                        'surfaces' => ['M', 'D'],
                        'notes' => 'Caries superficial',
                    ],
                ],
            ]
        );

        $response->assertStatus(200);
        $response->assertJson(['ok' => true]);

        $patient->refresh();
        $this->assertNotNull($patient->clinicalRecord);
        $this->assertDatabaseHas('odontogram', [
            'tooth_number' => 11,
            'condition' => 'caries',
            'treatment' => 'empaste',
        ]);
    }

    public function test_save_multiple_teeth(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();
        ClinicalRecord::factory()->forClinic($clinic)->create([
            'patient_id' => $patient->id,
        ]);

        $response = $this->actingAs($user)->post(
            route('patients.clinical_record.odontogram.update', $patient),
            [
                'teeth' => [
                    ['tooth_number' => 11, 'condition' => 'caries', 'treatment' => 'empaste'],
                    ['tooth_number' => 12, 'condition' => 'sano'],
                    ['tooth_number' => 13, 'condition' => 'restauracion', 'treatment' => 'corona'],
                    ['tooth_number' => 14, 'condition' => 'extraccion', 'notes' => 'Extraer urgente'],
                ],
            ]
        );

        $response->assertJson(['ok' => true]);

        $this->assertDatabaseHas('odontogram', ['tooth_number' => 11, 'condition' => 'caries']);
        $this->assertDatabaseHas('odontogram', ['tooth_number' => 12, 'condition' => 'sano']);
        $this->assertDatabaseHas('odontogram', ['tooth_number' => 13, 'condition' => 'restauracion']);
        $this->assertDatabaseHas('odontogram', ['tooth_number' => 14, 'condition' => 'extraccion']);
    }

    public function test_update_existing_teeth_delete_and_recreate(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();
        $record = ClinicalRecord::factory()->forClinic($clinic)->create([
            'patient_id' => $patient->id,
        ]);

        $record->odontogram()->create([
            'tooth_number' => 11,
            'condition' => 'caries',
            'treatment' => 'empaste',
        ]);
        $record->odontogram()->create([
            'tooth_number' => 12,
            'condition' => 'caries',
            'treatment' => 'extraccion',
        ]);

        $this->assertEquals(2, $record->odontogram()->count());

        $this->actingAs($user)->post(
            route('patients.clinical_record.odontogram.update', $patient),
            [
                'teeth' => [
                    ['tooth_number' => 11, 'condition' => 'restauracion', 'treatment' => 'corona'],
                    ['tooth_number' => 13, 'condition' => 'sano'],
                ],
            ]
        );

        $this->assertEquals(2, $record->odontogram()->count());
        $this->assertDatabaseHas('odontogram', ['tooth_number' => 11, 'condition' => 'restauracion']);
        $this->assertDatabaseMissing('odontogram', ['tooth_number' => 12]);
        $this->assertDatabaseHas('odontogram', ['tooth_number' => 13, 'condition' => 'sano']);
    }

    public function test_validation_tooth_number_range_min(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();

        $response = $this->actingAs($user)->post(
            route('patients.clinical_record.odontogram.update', $patient),
            [
                'teeth' => [
                    ['tooth_number' => 10],
                ],
            ]
        );

        $response->assertSessionHasErrors('teeth.0.tooth_number');
    }

    public function test_validation_tooth_number_range_max(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();

        $response = $this->actingAs($user)->post(
            route('patients.clinical_record.odontogram.update', $patient),
            [
                'teeth' => [
                    ['tooth_number' => 49],
                ],
            ]
        );

        $response->assertSessionHasErrors('teeth.0.tooth_number');
    }

    public function test_validation_tooth_number_valid_range_11_48(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();

        $response = $this->actingAs($user)->post(
            route('patients.clinical_record.odontogram.update', $patient),
            [
                'teeth' => [
                    ['tooth_number' => 11],
                    ['tooth_number' => 48],
                    ['tooth_number' => 25],
                ],
            ]
        );

        $response->assertJson(['ok' => true]);
    }

    public function test_returns_json_response(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();

        $response = $this->actingAs($user)->post(
            route('patients.clinical_record.odontogram.update', $patient),
            [
                'teeth' => [
                    ['tooth_number' => 11, 'condition' => 'sano'],
                ],
            ]
        );

        $response->assertJson(['ok' => true]);
        $response->assertHeader('Content-Type', 'application/json');
    }

    public function test_save_with_surfaces(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();
        ClinicalRecord::factory()->forClinic($clinic)->create([
            'patient_id' => $patient->id,
        ]);

        $this->actingAs($user)->post(
            route('patients.clinical_record.odontogram.update', $patient),
            [
                'teeth' => [
                    [
                        'tooth_number' => 16,
                        'condition' => 'caries',
                        'surfaces' => ['M', 'O', 'D'],
                    ],
                ],
            ]
        );

        $tooth = Odontogram::where('tooth_number', 16)->first();
        $this->assertNotNull($tooth);
        $this->assertEquals(['M', 'O', 'D'], $tooth->surfaces);
    }

    public function test_multi_tenant_isolation_odontogram(): void
    {
        [$clinic1, $user1] = $this->createAuthenticatedUser();
        $clinic2 = Clinic::factory()->create();
        $patientFromOtherClinic = Patient::factory()->forClinic($clinic2)->create();

        $response = $this->actingAs($user1)->post(
            route('patients.clinical_record.odontogram.update', $patientFromOtherClinic),
            [
                'teeth' => [
                    ['tooth_number' => 11, 'condition' => 'caries'],
                ],
            ]
        );

        $response->assertStatus(403);
    }
}
