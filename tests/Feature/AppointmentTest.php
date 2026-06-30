<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\User;
use App\Models\Patient;
use App\Models\Clinic;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppointmentTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Patient $patient;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesSeeder::class);

        $clinic = Clinic::factory()->create();
        $this->user = User::factory()->create(['clinic_id' => $clinic->id]);
        $this->user->assignRole('admin');
        $this->patient = Patient::factory()->create(['clinic_id' => $clinic->id]);
    }

    public function test_can_view_appointments_calendar()
    {
        $response = $this->actingAs($this->user)->get(route('appointments.calendar'));
        $response->assertOk();
    }

    public function test_can_create_appointment()
    {
        $doctor = User::factory()->create(['clinic_id' => $this->user->clinic_id]);
        $doctor->assignRole('doctor');

        $response = $this->actingAs($this->user)->post(route('appointments.store'), [
            'patient_id' => $this->patient->id,
            'doctor_id'  => $doctor->id,
            'start_at'   => now()->addDay()->format('Y-m-d H:i:s'),
            'end_at'     => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
            'title'      => 'Test Appointment',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('appointments', ['title' => 'Test Appointment']);
    }

    public function test_cannot_create_appointment_for_other_clinic()
    {
        $otherClinic = Clinic::factory()->create();
        $otherPatient = Patient::factory()->create(['clinic_id' => $otherClinic->id]);

        $response = $this->actingAs($this->user)->post(route('appointments.store'), [
            'patient_id' => $otherPatient->id,
            'doctor_id'  => $this->user->id,
            'start_at'   => now()->addDay()->format('Y-m-d H:i:s'),
            'end_at'     => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
        ]);

        $response->assertSessionHasErrors('patient_id');
    }

    public function test_can_update_appointment_status()
    {
        $doctor = User::factory()->create(['clinic_id' => $this->user->clinic_id]);
        $appointment = Appointment::factory()->create([
            'clinic_id'  => $this->user->clinic_id,
            'patient_id' => $this->patient->id,
            'doctor_id'  => $doctor->id,
        ]);

        $response = $this->actingAs($this->user)
            ->patch(route('appointments.update-status', $appointment), [
                'status' => 'completed',
            ]);

        $response->assertRedirect();
        $this->assertEquals('completed', $appointment->fresh()->status);
    }
}
