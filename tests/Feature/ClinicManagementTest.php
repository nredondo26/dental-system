<?php

namespace Tests\Feature;

use App\Models\Clinic;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClinicManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RolesSeeder::class);
    }

    private function createSuperAdmin(): User
    {
        $user = User::factory()->create([
            'clinic_id' => null,
        ]);
        $user->assignRole('super-admin');
        return $user;
    }

    private function createAdmin(): User
    {
        $clinic = Clinic::factory()->create();
        $user = User::factory()->forClinic($clinic)->create();
        $user->assignRole('admin');
        return $user;
    }

    public function test_create_clinic_with_valid_data(): void
    {
        $superAdmin = $this->createSuperAdmin();

        $response = $this->actingAs($superAdmin)->post(route('admin.clinics.store'), [
            'name' => 'Nueva Clínica Dental',
            'rfc' => 'ABC123456XYZ',
            'address' => 'Calle Principal 123',
            'phone' => '555-1234',
            'email' => 'clinica@test.com',
            'primary_color' => '#0d6efd',
            'secondary_color' => '#6c757d',
            'currency' => 'MXN',
            'timezone' => 'America/Mexico_City',
            'locale' => 'es',
        ]);

        $response->assertRedirect(route('admin.clinics.index'));
        $this->assertDatabaseHas('clinics', [
            'name' => 'Nueva Clínica Dental',
            'email' => 'clinica@test.com',
        ]);
    }

    public function test_create_clinic_with_currency_mxn(): void
    {
        $superAdmin = $this->createSuperAdmin();

        $this->actingAs($superAdmin)->post(route('admin.clinics.store'), [
            'name' => 'Clínica MXN',
            'currency' => 'MXN',
        ]);

        $this->assertDatabaseHas('clinics', ['name' => 'Clínica MXN', 'currency' => 'MXN']);
    }

    public function test_create_clinic_with_currency_usd(): void
    {
        $superAdmin = $this->createSuperAdmin();

        $this->actingAs($superAdmin)->post(route('admin.clinics.store'), [
            'name' => 'Clínica USD',
            'currency' => 'USD',
        ]);

        $this->assertDatabaseHas('clinics', ['name' => 'Clínica USD', 'currency' => 'USD']);
    }

    public function test_create_clinic_with_currency_eur(): void
    {
        $superAdmin = $this->createSuperAdmin();

        $this->actingAs($superAdmin)->post(route('admin.clinics.store'), [
            'name' => 'Clínica EUR',
            'currency' => 'EUR',
        ]);

        $this->assertDatabaseHas('clinics', ['name' => 'Clínica EUR', 'currency' => 'EUR']);
    }

    public function test_create_clinic_with_currency_cop(): void
    {
        $superAdmin = $this->createSuperAdmin();

        $this->actingAs($superAdmin)->post(route('admin.clinics.store'), [
            'name' => 'Clínica COP',
            'currency' => 'COP',
        ]);

        $this->assertDatabaseHas('clinics', ['name' => 'Clínica COP', 'currency' => 'COP']);
    }

    public function test_edit_clinic(): void
    {
        $superAdmin = $this->createSuperAdmin();
        $clinic = Clinic::factory()->create();

        $response = $this->actingAs($superAdmin)->put(route('admin.clinics.update', $clinic), [
            'name' => 'Clínica Actualizada',
            'rfc' => 'RFC123456XYZ',
            'active' => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('clinics', [
            'id' => $clinic->id,
            'name' => 'Clínica Actualizada',
        ]);
    }

    public function test_cannot_create_clinic_as_non_super_admin(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->post(route('admin.clinics.store'), [
            'name' => 'Clínica No Autorizada',
        ]);

        $response->assertStatus(403);
    }

    public function test_non_super_admin_cannot_access_clinics_index(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('admin.clinics.index'));

        $response->assertStatus(403);
    }

    public function test_update_clinic_settings(): void
    {
        $superAdmin = $this->createSuperAdmin();
        $clinic = Clinic::factory()->create();

        $response = $this->actingAs($superAdmin)->put(route('admin.clinics.settings.update', $clinic), [
            'appointment_duration' => 30,
            'working_hours_start' => '09:00',
            'working_hours_end' => '18:00',
            'tax_name' => 'IVA',
            'tax_rate' => 16,
            'invoice_footer' => 'Gracias por su visita',
        ]);

        $response->assertRedirect();
        $clinic->refresh();
        $this->assertEquals(30, $clinic->getSetting('appointment_duration'));
        $this->assertEquals('09:00', $clinic->getSetting('working_hours_start'));
        $this->assertEquals('18:00', $clinic->getSetting('working_hours_end'));
        $this->assertEquals('IVA', $clinic->getSetting('tax_name'));
        $this->assertEquals(16, $clinic->getSetting('tax_rate'));
    }

    public function test_logo_upload_on_create(): void
    {
        Storage::fake('public');
        $superAdmin = $this->createSuperAdmin();

        $file = UploadedFile::fake()->image('logo.png', 100, 100);

        $this->actingAs($superAdmin)->post(route('admin.clinics.store'), [
            'name' => 'Clínica con Logo',
            'logo' => $file,
        ]);

        $clinic = Clinic::where('name', 'Clínica con Logo')->first();
        $this->assertNotNull($clinic->logo);
        Storage::disk('public')->assertExists($clinic->logo);
    }

    public function test_logo_upload_on_update(): void
    {
        Storage::fake('public');
        $superAdmin = $this->createSuperAdmin();
        $clinic = Clinic::factory()->create();

        $file = UploadedFile::fake()->image('new-logo.png', 100, 100);

        $this->actingAs($superAdmin)->put(route('admin.clinics.update', $clinic), [
            'name' => $clinic->name,
            'logo' => $file,
            'active' => true,
        ]);

        $clinic->refresh();
        $this->assertNotNull($clinic->logo);
        Storage::disk('public')->assertExists($clinic->logo);
    }
}
