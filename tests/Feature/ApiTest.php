<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Patient;
use App\Models\Clinic;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private string $token;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesSeeder::class);

        $clinic = Clinic::factory()->create();
        $this->user = User::factory()->create(['clinic_id' => $clinic->id]);
        $this->user->assignRole('admin');
        $this->token = $this->user->createToken('test')->plainTextToken;
    }

    public function test_can_login_via_api()
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email'    => $this->user->email,
            'password' => 'password',
        ]);

        $response->assertOk();
        $response->assertJsonStructure(['token', 'user']);
    }

    public function test_unauthenticated_access_returns_401()
    {
        $response = $this->getJson('/api/v1/patients');
        $response->assertStatus(401);
    }

    public function test_can_list_patients_via_api()
    {
        Patient::factory()->count(3)->create(['clinic_id' => $this->user->clinic_id]);

        $response = $this->withToken($this->token)->getJson('/api/v1/patients');
        $response->assertOk();
        $response->assertJsonCount(3, 'data');
    }

    public function test_can_create_patient_via_api()
    {
        $response = $this->withToken($this->token)->postJson('/api/v1/patients', [
            'first_name' => 'María',
            'last_name'  => 'López',
            'email'      => 'maria@example.com',
            'phone'      => '555-0101',
            'birth_date' => '1990-01-15',
            'gender'     => 'female',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('patients', ['email' => 'maria@example.com']);
    }

    public function test_can_list_services_via_api()
    {
        $response = $this->withToken($this->token)->getJson('/api/v1/services');
        $response->assertOk();
    }

    public function test_can_list_doctors_via_api()
    {
        $doctor = User::factory()->create(['clinic_id' => $this->user->clinic_id]);
        $doctor->assignRole('doctor');

        $response = $this->withToken($this->token)->getJson('/api/v1/doctors');
        $response->assertOk();
    }
}
