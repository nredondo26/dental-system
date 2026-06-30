<?php

namespace Tests\Feature;

use App\Models\Clinic;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiPatientTest extends TestCase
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

    public function test_list_patients_with_search(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        Patient::factory()->forClinic($clinic)->create([
            'first_name' => 'Buscado',
            'email' => 'buscado@test.com',
        ]);
        Patient::factory()->forClinic($clinic)->create([
            'first_name' => 'Otro',
            'email' => 'otro@test.com',
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/v1/patients?search=Buscado');

        $response->assertStatus(200);
        $response->assertJsonFragment(['first_name' => 'Buscado']);
        $response->assertJsonMissing(['first_name' => 'Otro']);
    }

    public function test_create_patient_via_api(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/v1/patients', [
                'first_name' => 'API',
                'last_name' => 'Patient',
                'email' => 'api@patient.com',
                'phone' => '555-API',
                'gender' => 'male',
                'blood_type' => 'A+',
            ]);

        $response->assertStatus(201);
        $response->assertJsonFragment(['first_name' => 'API']);
        $this->assertDatabaseHas('patients', [
            'clinic_id' => $clinic->id,
            'email' => 'api@patient.com',
        ]);
    }

    public function test_show_patient_via_api(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create([
            'first_name' => 'Visible',
            'last_name' => 'API',
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson("/api/v1/patients/{$patient->id}");

        $response->assertStatus(200);
        $response->assertJsonFragment(['first_name' => 'Visible']);
    }

    public function test_update_patient_via_api(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create([
            'first_name' => 'Original',
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->putJson("/api/v1/patients/{$patient->id}", [
                'first_name' => 'Updated',
                'last_name' => $patient->last_name,
            ]);

        $response->assertStatus(200);
        $response->assertJsonFragment(['first_name' => 'Updated']);
        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'first_name' => 'Updated',
        ]);
    }

    public function test_deactivate_patient_via_api(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create([
            'active' => true,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->deleteJson("/api/v1/patients/{$patient->id}");

        $response->assertStatus(200);
        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'active' => false,
        ]);
    }

    public function test_requires_authentication(): void
    {
        $response = $this->getJson('/api/v1/patients');

        $response->assertStatus(401);
    }

    public function test_multi_tenant_isolation_api(): void
    {
        [$clinic1, $user1] = $this->createAuthenticatedUser();
        $clinic2 = Clinic::factory()->create();
        $patientFromClinic2 = Patient::factory()->forClinic($clinic2)->create([
            'first_name' => 'OtraClínica',
        ]);

        $token = $user1->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson("/api/v1/patients?search=OtraClínica");

        $response->assertStatus(200);
        $response->assertJsonMissing(['first_name' => 'OtraClínica']);
    }

    public function test_search_by_code_api(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        Patient::factory()->forClinic($clinic)->create([
            'code' => 'PAC-00100',
            'first_name' => 'CodeSearch',
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/v1/patients?search=PAC-00100');

        $response->assertStatus(200);
        $response->assertJsonFragment(['first_name' => 'CodeSearch']);
    }

    public function test_create_patient_auto_generates_code_api(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/v1/patients', [
                'first_name' => 'AutoCode',
                'last_name' => 'Test',
            ]);

        $response->assertStatus(201);
        $response->assertJsonFragment(['first_name' => 'AutoCode']);
        $this->assertStringContainsString('PAC-', $response->json('code'));
    }

    public function test_filter_by_active(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        Patient::factory()->forClinic($clinic)->create([
            'first_name' => 'Activo',
            'active' => true,
        ]);
        Patient::factory()->forClinic($clinic)->create([
            'first_name' => 'Inactivo',
            'active' => false,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/v1/patients?active=true');

        $response->assertStatus(200);
        $response->assertJsonFragment(['first_name' => 'Activo']);
        $response->assertJsonMissing(['first_name' => 'Inactivo']);
    }

    public function test_cannot_show_patient_from_another_clinic_api(): void
    {
        [$clinic1, $user1] = $this->createAuthenticatedUser();
        $clinic2 = Clinic::factory()->create();
        $patientFromClinic2 = Patient::factory()->forClinic($clinic2)->create();

        $token = $user1->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson("/api/v1/patients/{$patientFromClinic2->id}");

        $response->assertStatus(403);
    }

    public function test_cannot_update_patient_from_another_clinic_api(): void
    {
        [$clinic1, $user1] = $this->createAuthenticatedUser();
        $clinic2 = Clinic::factory()->create();
        $patientFromClinic2 = Patient::factory()->forClinic($clinic2)->create();

        $token = $user1->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->putJson("/api/v1/patients/{$patientFromClinic2->id}", [
                'first_name' => 'Hacked',
                'last_name' => 'Name',
            ]);

        $response->assertStatus(403);
    }

    public function test_paginated_list(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        Patient::factory()->count(25)->forClinic($clinic)->create();

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/v1/patients?per_page=10');

        $response->assertStatus(200);
        $response->assertJsonStructure(['data', 'meta', 'links']);
    }

    public function test_validation_error_on_create(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/v1/patients', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['first_name', 'last_name']);
    }
}
