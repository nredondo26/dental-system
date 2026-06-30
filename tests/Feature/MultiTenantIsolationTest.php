<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\InventoryItem;
use App\Models\Patient;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MultiTenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesSeeder::class);
    }

    public function test_admin_from_clinic_1_cannot_see_patient_from_clinic_2(): void
    {
        $clinic1 = Clinic::factory()->create(['name' => 'Clínica Uno']);
        $clinic2 = Clinic::factory()->create(['name' => 'Clínica Dos']);

        $admin1 = User::factory()->forClinic($clinic1)->create();
        $admin1->assignRole('admin');

        $patientFromClinic2 = Patient::factory()->forClinic($clinic2)->create([
            'first_name' => 'Paciente',
            'last_name' => 'Ajeno',
        ]);

        app()->instance('clinic', $clinic1);
        config(['app.clinic_id' => $clinic1->id]);

        $response = $this->actingAs($admin1)->get(route('patients.show', $patientFromClinic2));

        $response->assertStatus(403);
    }

    public function test_admin_from_clinic_2_cannot_see_patient_from_clinic_1(): void
    {
        $clinic1 = Clinic::factory()->create(['name' => 'Clínica Uno']);
        $clinic2 = Clinic::factory()->create(['name' => 'Clínica Dos']);

        $admin2 = User::factory()->forClinic($clinic2)->create();
        $admin2->assignRole('admin');

        $patientFromClinic1 = Patient::factory()->forClinic($clinic1)->create([
            'first_name' => 'Paciente',
            'last_name' => 'Local',
        ]);

        app()->instance('clinic', $clinic2);
        config(['app.clinic_id' => $clinic2->id]);

        $response = $this->actingAs($admin2)->get(route('patients.show', $patientFromClinic1));

        $response->assertStatus(403);
    }

    public function test_search_does_not_leak_across_clinics(): void
    {
        $clinic1 = Clinic::factory()->create(['name' => 'Clínica Uno']);
        $clinic2 = Clinic::factory()->create(['name' => 'Clínica Dos']);

        $admin1 = User::factory()->forClinic($clinic1)->create();
        $admin1->assignRole('admin');

        Patient::factory()->forClinic($clinic1)->create([
            'first_name' => 'Juan',
            'last_name' => 'Pérez',
            'email' => 'juan@clinica1.com',
        ]);

        Patient::factory()->forClinic($clinic2)->create([
            'first_name' => 'Juan',
            'last_name' => 'Pérez',
            'email' => 'juan@clinica2.com',
        ]);

        app()->instance('clinic', $clinic1);
        config(['app.clinic_id' => $clinic1->id]);

        $response = $this->actingAs($admin1)->get(route('patients.index', ['search' => 'Juan']));

        $response->assertStatus(200);
        $response->assertSee('juan@clinica1.com');
        $response->assertDontSee('juan@clinica2.com');
    }

    public function test_appointments_respect_clinic_boundaries(): void
    {
        $clinic1 = Clinic::factory()->create();
        $clinic2 = Clinic::factory()->create();

        $admin1 = User::factory()->forClinic($clinic1)->create();
        $admin1->assignRole('admin');

        $patient1 = Patient::factory()->forClinic($clinic1)->create();
        $doctor1 = User::factory()->forClinic($clinic1)->create();
        $doctor1->assignRole('doctor');

        $patient2 = Patient::factory()->forClinic($clinic2)->create();
        $doctor2 = User::factory()->forClinic($clinic2)->create();
        $doctor2->assignRole('doctor');

        Appointment::factory()->forClinic($clinic1)->create([
            'patient_id' => $patient1->id,
            'doctor_id' => $doctor1->id,
            'title' => 'Cita Clínica 1',
            'reason' => 'Cita Clínica 1',
        ]);

        Appointment::factory()->forClinic($clinic2)->create([
            'patient_id' => $patient2->id,
            'doctor_id' => $doctor2->id,
            'title' => 'Cita Clínica 2',
            'reason' => 'Cita Clínica 2',
        ]);

        app()->instance('clinic', $clinic1);
        config(['app.clinic_id' => $clinic1->id]);

        $response = $this->actingAs($admin1)->get(route('appointments.index'));

        $response->assertStatus(200);
        $response->assertSee('Cita Clínica 1');
        $response->assertDontSee('Cita Clínica 2');
    }

    public function test_services_respect_clinic_boundaries(): void
    {
        $clinic1 = Clinic::factory()->create();
        $clinic2 = Clinic::factory()->create();

        $admin1 = User::factory()->forClinic($clinic1)->create();
        $admin1->assignRole('admin');

        Service::factory()->forClinic($clinic1)->create(['name' => 'Servicio Clínica 1']);
        Service::factory()->forClinic($clinic2)->create(['name' => 'Servicio Clínica 2']);

        app()->instance('clinic', $clinic1);
        config(['app.clinic_id' => $clinic1->id]);

        $response = $this->actingAs($admin1)->get(route('admin.services.index'));

        $response->assertStatus(200);
        $response->assertSee('Servicio Clínica 1');
        $response->assertDontSee('Servicio Clínica 2');
    }

    public function test_inventory_respects_clinic_boundaries(): void
    {
        $clinic1 = Clinic::factory()->create();
        $clinic2 = Clinic::factory()->create();

        $admin1 = User::factory()->forClinic($clinic1)->create();
        $admin1->assignRole('admin');

        InventoryItem::factory()->forClinic($clinic1)->create(['name' => 'Item Clínica 1']);
        InventoryItem::factory()->forClinic($clinic2)->create(['name' => 'Item Clínica 2']);

        app()->instance('clinic', $clinic1);
        config(['app.clinic_id' => $clinic1->id]);

        $response = $this->actingAs($admin1)->get(route('admin.inventory.index'));

        $response->assertStatus(200);
        $response->assertSee('Item Clínica 1');
        $response->assertDontSee('Item Clínica 2');
    }

    public function test_cannot_edit_service_from_another_clinic(): void
    {
        $clinic1 = Clinic::factory()->create();
        $clinic2 = Clinic::factory()->create();

        $admin1 = User::factory()->forClinic($clinic1)->create();
        $admin1->assignRole('admin');

        $serviceFromClinic2 = Service::factory()->forClinic($clinic2)->create();

        app()->instance('clinic', $clinic1);
        config(['app.clinic_id' => $clinic1->id]);

        $response = $this->actingAs($admin1)->put(route('admin.services.update', $serviceFromClinic2), [
            'name' => 'Hacked',
            'price' => 0,
            'duration_minutes' => 15,
        ]);

        $response->assertStatus(403);
    }

    public function test_cannot_update_appointment_from_another_clinic(): void
    {
        $clinic1 = Clinic::factory()->create();
        $clinic2 = Clinic::factory()->create();

        $admin1 = User::factory()->forClinic($clinic1)->create();
        $admin1->assignRole('admin');

        $patient2 = Patient::factory()->forClinic($clinic2)->create();
        $doctor2 = User::factory()->forClinic($clinic2)->create();
        $doctor2->assignRole('doctor');

        $appointmentFromClinic2 = Appointment::factory()->forClinic($clinic2)->create([
            'patient_id' => $patient2->id,
            'doctor_id' => $doctor2->id,
        ]);

        app()->instance('clinic', $clinic1);
        config(['app.clinic_id' => $clinic1->id]);

        $response = $this->actingAs($admin1)->put(route('appointments.update', $appointmentFromClinic2), [
            'start_at' => now()->addDay()->format('Y-m-d H:i:s'),
            'end_at' => now()->addDay()->addHour()->format('Y-m-d H:i:s'),
        ]);

        $response->assertStatus(403);
    }

    public function test_clinic_isolation_on_dashboard_stats(): void
    {
        $clinic1 = Clinic::factory()->create();
        $clinic2 = Clinic::factory()->create();

        $admin1 = User::factory()->forClinic($clinic1)->create();
        $admin1->assignRole('admin');

        Patient::factory()->count(3)->forClinic($clinic1)->create();
        Patient::factory()->count(7)->forClinic($clinic2)->create();

        app()->instance('clinic', $clinic1);
        config(['app.clinic_id' => $clinic1->id]);

        $response = $this->actingAs($admin1)->get(route('dashboard'));

        $response->assertStatus(200);
    }

    public function test_each_clinic_has_independent_patient_count(): void
    {
        $clinic1 = Clinic::factory()->create();
        $clinic2 = Clinic::factory()->create();

        Patient::factory()->count(2)->forClinic($clinic1)->create();
        Patient::factory()->count(5)->forClinic($clinic2)->create();

        $this->assertEquals(2, Patient::where('clinic_id', $clinic1->id)->count());
        $this->assertEquals(5, Patient::where('clinic_id', $clinic2->id)->count());
    }

    public function test_appointment_calendar_events_respect_clinic_boundaries(): void
    {
        $clinic1 = Clinic::factory()->create();
        $clinic2 = Clinic::factory()->create();

        $admin1 = User::factory()->forClinic($clinic1)->create();
        $admin1->assignRole('admin');

        $patient1 = Patient::factory()->forClinic($clinic1)->create();
        $doctor1 = User::factory()->forClinic($clinic1)->create();
        $doctor1->assignRole('doctor');

        Appointment::factory()->forClinic($clinic2)->create([
            'patient_id' => $patient1->id,
            'doctor_id' => $doctor1->id,
            'start_at' => now()->addDay(),
            'end_at' => now()->addDay()->addHour(),
            'title' => 'Otra clínica',
        ]);

        app()->instance('clinic', $clinic1);
        config(['app.clinic_id' => $clinic1->id]);

        $response = $this->actingAs($admin1)->get(route('appointments.calendar-events', [
            'start' => now()->startOfMonth()->toIso8601String(),
            'end' => now()->endOfMonth()->toIso8601String(),
        ]));

        $response->assertStatus(200);
        $response->assertDontSee('Otra clínica');
    }
}
