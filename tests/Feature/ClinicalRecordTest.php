<?php

namespace Tests\Feature;

use App\Models\Clinic;
use App\Models\ClinicalRecord;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClinicalRecordTest extends TestCase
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

    public function test_create_medical_history(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();

        $response = $this->actingAs($user)->put(route('patients.clinical_record.update', $patient), [
            'has_allergies' => '1',
            'allergies_detail' => 'Alergia a la penicilina',
            'has_hypertension' => '1',
            'has_diabetes' => '0',
            'is_smoker' => '1',
            'chief_complaint' => 'Dolor en muela del juicio',
            'dental_history' => 'Se realizó limpieza hace 6 meses',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('clinical_records', [
            'patient_id' => $patient->id,
            'clinic_id' => $clinic->id,
            'has_allergies' => 1,
            'allergies_detail' => 'Alergia a la penicilina',
            'has_hypertension' => 1,
            'has_diabetes' => 0,
            'is_smoker' => 1,
            'chief_complaint' => 'Dolor en muela del juicio',
        ]);
    }

    public function test_update_medical_history(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();
        ClinicalRecord::factory()->forClinic($clinic)->create([
            'patient_id' => $patient->id,
            'has_allergies' => false,
        ]);

        $response = $this->actingAs($user)->put(route('patients.clinical_record.update', $patient), [
            'has_allergies' => '1',
            'allergies_detail' => 'Alergia al látex',
            'has_diabetes' => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('clinical_records', [
            'patient_id' => $patient->id,
            'has_allergies' => 1,
            'allergies_detail' => 'Alergia al látex',
            'has_diabetes' => 1,
        ]);
    }

    public function test_view_clinical_record(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();
        ClinicalRecord::factory()->forClinic($clinic)->create([
            'patient_id' => $patient->id,
        ]);

        $response = $this->actingAs($user)->get(route('patients.clinical_record.show', $patient));

        $response->assertStatus(200);
    }

    public function test_edit_clinical_record(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();

        $response = $this->actingAs($user)->get(route('patients.clinical_record.edit', $patient));

        $response->assertStatus(200);
    }

    public function test_upload_image(): void
    {
        Storage::fake('public');
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();
        ClinicalRecord::factory()->forClinic($clinic)->create([
            'patient_id' => $patient->id,
        ]);

        $file = UploadedFile::fake()->image('xray.jpg', 200, 200);

        $response = $this->actingAs($user)->post(route('patients.clinical_record.images.store', $patient), [
            'image' => $file,
            'type' => 'xray',
            'description' => 'Radiografía panorámica',
        ]);

        $response->assertRedirect();
    }

    public function test_multi_tenant_isolation_clinical_record(): void
    {
        [$clinic1, $user1] = $this->createAuthenticatedUser();
        $clinic2 = Clinic::factory()->create();
        $patientFromOtherClinic = Patient::factory()->forClinic($clinic2)->create();

        $response = $this->actingAs($user1)->get(route('patients.clinical_record.show', $patientFromOtherClinic));

        $response->assertStatus(403);
    }

    public function test_boolean_fields_default_to_false(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();

        $this->actingAs($user)->put(route('patients.clinical_record.update', $patient), []);

        $this->assertDatabaseHas('clinical_records', [
            'patient_id' => $patient->id,
            'has_allergies' => 0,
            'has_hypertension' => 0,
            'has_diabetes' => 0,
            'has_heart_disease' => 0,
            'is_smoker' => 0,
        ]);
    }

    public function test_all_medical_boolean_fields(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();

        $this->actingAs($user)->put(route('patients.clinical_record.update', $patient), [
            'has_allergies' => '1',
            'under_medical_treatment' => '1',
            'takes_medications' => '1',
            'has_hypertension' => '1',
            'has_diabetes' => '1',
            'has_heart_disease' => '1',
            'has_coagulopathy' => '1',
            'has_hepatitis' => '1',
            'has_hiv' => '1',
            'is_pregnant' => '1',
            'is_smoker' => '1',
            'is_alcoholic' => '1',
            'had_dental_surgery' => '1',
            'had_orthodontics' => '1',
            'grinds_teeth' => '1',
        ]);

        $record = ClinicalRecord::where('patient_id', $patient->id)->first();
        $this->assertTrue((bool) $record->has_allergies);
        $this->assertTrue((bool) $record->under_medical_treatment);
        $this->assertTrue((bool) $record->takes_medications);
        $this->assertTrue((bool) $record->has_hypertension);
        $this->assertTrue((bool) $record->has_diabetes);
        $this->assertTrue((bool) $record->has_heart_disease);
        $this->assertTrue((bool) $record->has_coagulopathy);
        $this->assertTrue((bool) $record->has_hepatitis);
        $this->assertTrue((bool) $record->has_hiv);
        $this->assertTrue((bool) $record->is_pregnant);
        $this->assertTrue((bool) $record->is_smoker);
        $this->assertTrue((bool) $record->is_alcoholic);
        $this->assertTrue((bool) $record->had_dental_surgery);
        $this->assertTrue((bool) $record->had_orthodontics);
        $this->assertTrue((bool) $record->grinds_teeth);
    }
}
