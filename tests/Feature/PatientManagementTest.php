<?php

namespace Tests\Feature;

use App\Models\Clinic;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientManagementTest extends TestCase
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

    public function test_create_patient(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();

        $response = $this->actingAs($user)->post(route('patients.store'), [
            'first_name' => 'Juan',
            'last_name' => 'Pérez',
            'email' => 'juan@example.com',
            'phone' => '555-1234',
            'birth_date' => '1990-01-15',
            'gender' => 'male',
            'blood_type' => 'O+',
            'address' => 'Calle 123',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('patients', [
            'clinic_id' => $clinic->id,
            'first_name' => 'Juan',
            'last_name' => 'Pérez',
            'email' => 'juan@example.com',
        ]);
    }

    public function test_create_patient_auto_generates_code(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();

        $this->actingAs($user)->post(route('patients.store'), [
            'first_name' => 'María',
            'last_name' => 'López',
        ]);

        $patient = Patient::where('first_name', 'María')->first();
        $this->assertNotNull($patient->code);
        $this->assertStringStartsWith('PAC-', $patient->code);
    }

    public function test_list_patients_paginated(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        Patient::factory()->count(3)->forClinic($clinic)->create();

        $response = $this->actingAs($user)->get(route('patients.index'));

        $response->assertStatus(200);
        $response->assertSee('PAC-');
    }

    public function test_search_patients_by_name(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        Patient::factory()->forClinic($clinic)->create(['first_name' => 'Roberto', 'last_name' => 'García']);
        Patient::factory()->forClinic($clinic)->create(['first_name' => 'Ana', 'last_name' => 'Martínez']);

        $response = $this->actingAs($user)->get(route('patients.index', ['search' => 'Roberto']));

        $response->assertStatus(200);
        $response->assertSee('Roberto');
        $response->assertDontSee('Ana');
    }

    public function test_search_patients_by_email(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        Patient::factory()->forClinic($clinic)->create(['email' => 'buscar@test.com', 'first_name' => 'Buscado']);
        Patient::factory()->forClinic($clinic)->create(['email' => 'otro@test.com', 'first_name' => 'Otro']);

        $response = $this->actingAs($user)->get(route('patients.index', ['search' => 'buscar@test.com']));

        $response->assertStatus(200);
        $response->assertSee('Buscado');
    }

    public function test_search_patients_by_code(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create(['code' => 'PAC-99999']);

        $response = $this->actingAs($user)->get(route('patients.index', ['search' => 'PAC-99999']));

        $response->assertStatus(200);
        $response->assertSee($patient->first_name);
    }

    public function test_edit_patient(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();

        $response = $this->actingAs($user)->put(route('patients.update', $patient), [
            'first_name' => 'Nombre Actualizado',
            'last_name' => $patient->last_name,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('patients', [
            'id' => $patient->id,
            'first_name' => 'Nombre Actualizado',
        ]);
    }

    public function test_cannot_view_patient_from_another_clinic(): void
    {
        [$clinic1, $user1] = $this->createAuthenticatedUser();
        $clinic2 = Clinic::factory()->create();
        $patientFromOtherClinic = Patient::factory()->forClinic($clinic2)->create();

        $response = $this->actingAs($user1)->get(route('patients.show', $patientFromOtherClinic));

        $response->assertStatus(403);
    }

    public function test_cannot_edit_patient_from_another_clinic(): void
    {
        [$clinic1, $user1] = $this->createAuthenticatedUser();
        $clinic2 = Clinic::factory()->create();
        $patientFromOtherClinic = Patient::factory()->forClinic($clinic2)->create();

        $response = $this->actingAs($user1)->put(route('patients.update', $patientFromOtherClinic), [
            'first_name' => 'Hacked',
            'last_name' => 'Name',
        ]);

        $response->assertStatus(403);
    }

    public function test_patient_code_increments_per_clinic(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();

        $p1 = Patient::factory()->forClinic($clinic)->create();
        $p2 = Patient::factory()->forClinic($clinic)->create();

        $code1 = (int) substr($p1->code, -5);
        $code2 = (int) substr($p2->code, -5);
        $this->assertEquals($code1 + 1, $code2);
    }

    public function test_show_patient(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();

        $response = $this->actingAs($user)->get(route('patients.show', $patient));

        $response->assertStatus(200);
        $response->assertSee($patient->first_name);
    }
}
