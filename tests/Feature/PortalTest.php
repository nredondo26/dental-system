<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesSeeder::class);
    }

    private function createPatientUser(): array
    {
        $clinic = Clinic::factory()->create();
        $patientUser = User::factory()->forClinic($clinic)->create([
            'email' => 'paciente@test.com',
        ]);
        $patientUser->assignRole('patient');

        $patient = Patient::factory()->forClinic($clinic)->create([
            'email' => 'paciente@test.com',
            'first_name' => 'María',
            'last_name' => 'Paciente',
        ]);

        app()->instance('clinic', $clinic);
        config(['app.clinic_id' => $clinic->id]);

        return [$clinic, $patientUser, $patient];
    }

    public function test_patient_can_access_dashboard(): void
    {
        [$clinic, $patientUser, $patient] = $this->createPatientUser();

        $response = $this->actingAs($patientUser)->get(route('portal.dashboard'));

        $response->assertStatus(200);
        $response->assertSee($patient->first_name);
    }

    public function test_patient_sees_their_appointments(): void
    {
        [$clinic, $patientUser, $patient] = $this->createPatientUser();
        $doctor = User::factory()->forClinic($clinic)->create();
        $doctor->assignRole('doctor');

        Appointment::factory()->forClinic($clinic)->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'reason' => 'Dolor de muela',
        ]);

        $response = $this->actingAs($patientUser)->get(route('portal.appointments'));

        $response->assertStatus(200);
        $response->assertSee('Dolor de muela');
    }

    public function test_book_appointment_form_loads_with_doctors(): void
    {
        [$clinic, $patientUser, $patient] = $this->createPatientUser();
        $doctor = User::factory()->forClinic($clinic)->create([
            'name' => 'Dr. Test',
        ]);
        $doctor->assignRole('doctor');

        $response = $this->actingAs($patientUser)->get(route('portal.book'));

        $response->assertStatus(200);
        $response->assertSee('Dr. Test');
    }

    public function test_book_appointment_stores_correctly(): void
    {
        [$clinic, $patientUser, $patient] = $this->createPatientUser();
        $doctor = User::factory()->forClinic($clinic)->create();
        $doctor->assignRole('doctor');

        $response = $this->actingAs($patientUser)->post(route('portal.book.store'), [
            'doctor_id' => $doctor->id,
            'preferred_date' => now()->addDays(3)->format('Y-m-d'),
            'preferred_time' => '10:00',
            'reason' => 'Dolor de muela',
        ]);

        $response->assertRedirect(route('portal.dashboard'));
        $this->assertDatabaseHas('appointments', [
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'reason' => 'Dolor de muela',
        ]);
    }

    public function test_book_appointment_without_time_defaults_to_09_00(): void
    {
        [$clinic, $patientUser, $patient] = $this->createPatientUser();
        $doctor = User::factory()->forClinic($clinic)->create();
        $doctor->assignRole('doctor');

        $date = now()->addDays(5)->format('Y-m-d');

        $this->actingAs($patientUser)->post(route('portal.book.store'), [
            'doctor_id' => $doctor->id,
            'preferred_date' => $date,
            'reason' => 'Revisión',
        ]);

        $this->assertDatabaseHas('appointments', [
            'patient_id' => $patient->id,
            'start_at' => $date . ' 09:00:00',
        ]);
    }

    public function test_profile_page_loads(): void
    {
        [$clinic, $patientUser, $patient] = $this->createPatientUser();

        $response = $this->actingAs($patientUser)->get(route('portal.profile'));

        $response->assertStatus(200);
        $response->assertSee($patient->first_name);
        $response->assertSee($patient->last_name);
    }

    public function test_non_patient_user_cannot_access_portal(): void
    {
        $clinic = Clinic::factory()->create();
        $adminUser = User::factory()->forClinic($clinic)->create();
        $adminUser->assignRole('admin');

        $response = $this->actingAs($adminUser)->get(route('portal.dashboard'));

        $response->assertStatus(403);
    }

    public function test_non_patient_cannot_book(): void
    {
        $clinic = Clinic::factory()->create();
        $adminUser = User::factory()->forClinic($clinic)->create();
        $adminUser->assignRole('admin');

        $response = $this->actingAs($adminUser)->get(route('portal.book'));

        $response->assertStatus(403);
    }

    public function test_patient_sees_only_their_data(): void
    {
        [$clinic, $patientUser, $patient] = $this->createPatientUser();
        $doctor = User::factory()->forClinic($clinic)->create();
        $doctor->assignRole('doctor');

        $otherPatient = Patient::factory()->forClinic($clinic)->create([
            'email' => 'otro@test.com',
        ]);

        Appointment::factory()->forClinic($clinic)->create([
            'patient_id' => $otherPatient->id,
            'doctor_id' => $doctor->id,
            'reason' => 'Cita de otro paciente',
        ]);

        Appointment::factory()->forClinic($clinic)->create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'reason' => 'Mi cita personal',
        ]);

        $response = $this->actingAs($patientUser)->get(route('portal.appointments'));

        $response->assertSee('Mi cita personal');
        $response->assertDontSee('Cita de otro paciente');
    }

    public function test_patient_no_record_shows_no_record_view(): void
    {
        $clinic = Clinic::factory()->create();
        $patientUser = User::factory()->forClinic($clinic)->create();
        $patientUser->assignRole('patient');

        $response = $this->actingAs($patientUser)->get(route('portal.dashboard'));

        $response->assertStatus(200);
    }
}
