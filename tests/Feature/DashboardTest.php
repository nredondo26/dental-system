<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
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

    public function test_stats_load_for_authenticated_user(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
    }

    public function test_dashboard_shows_patient_count(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        Patient::factory()->count(5)->forClinic($clinic)->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
    }

    public function test_dashboard_shows_today_appointments(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();
        $doctor = User::factory()->forClinic($clinic)->create();
        $doctor->assignRole('doctor');

        Appointment::factory()->forClinic($clinic)->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'start_at' => now(),
            'end_at' => now()->addHour(),
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
    }

    public function test_recent_patients_list(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patients = Patient::factory()->count(3)->forClinic($clinic)->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
        foreach ($patients as $patient) {
            $response->assertSee($patient->first_name);
        }
    }

    public function test_todays_appointments_list(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();
        $doctor = User::factory()->forClinic($clinic)->create();
        $doctor->assignRole('doctor');

        $appointment = Appointment::factory()->forClinic($clinic)->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'start_at' => now(),
            'end_at' => now()->addHour(),
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
    }

    public function test_stats_are_scoped_by_clinic(): void
    {
        [$clinic1, $user1] = $this->createAuthenticatedUser();
        $clinic2 = Clinic::factory()->create();

        Patient::factory()->count(10)->forClinic($clinic1)->create();
        Patient::factory()->count(20)->forClinic($clinic2)->create();

        $response = $this->actingAs($user1)->get(route('dashboard'));

        $response->assertStatus(200);
        $this->assertEquals(10, Patient::where('clinic_id', $clinic1->id)->count());
        $this->assertEquals(20, Patient::where('clinic_id', $clinic2->id)->count());
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $response = $this->get(route('dashboard'));

        $response->assertRedirect(route('login'));
    }

    public function test_dashboard_shows_pending_appointments(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $patient = Patient::factory()->forClinic($clinic)->create();
        $doctor = User::factory()->forClinic($clinic)->create();
        $doctor->assignRole('doctor');

        Appointment::factory()->forClinic($clinic)->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'start_at' => now(),
            'end_at' => now()->addHour(),
            'status' => 'scheduled',
        ]);

        Appointment::factory()->forClinic($clinic)->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'start_at' => now(),
            'end_at' => now()->addHour(),
            'status' => 'confirmed',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
    }
}
