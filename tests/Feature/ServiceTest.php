<?php

namespace Tests\Feature;

use App\Models\Clinic;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ServiceTest extends TestCase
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

    public function test_create_service_with_price_and_duration(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();

        $response = $this->actingAs($user)->post(route('admin.services.store'), [
            'category' => 'Restaurativo',
            'name' => 'Empaste dental',
            'description' => 'Empaste de resina compuesta',
            'price' => 800.00,
            'duration_minutes' => 30,
            'color' => '#00ff00',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('services', [
            'clinic_id' => $clinic->id,
            'name' => 'Empaste dental',
            'price' => 800.00,
            'duration_minutes' => 30,
        ]);
    }

    public function test_list_services(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        Service::factory()->count(3)->forClinic($clinic)->create();

        $response = $this->actingAs($user)->get(route('admin.services.index'));

        $response->assertStatus(200);
    }

    public function test_edit_service(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $service = Service::factory()->forClinic($clinic)->create([
            'name' => 'Original Name',
            'price' => 500,
            'duration_minutes' => 30,
        ]);

        $response = $this->actingAs($user)->put(route('admin.services.update', $service), [
            'name' => 'Updated Service',
            'price' => 750.00,
            'duration_minutes' => 45,
            'active' => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('services', [
            'id' => $service->id,
            'name' => 'Updated Service',
            'price' => 750.00,
            'duration_minutes' => 45,
        ]);
    }

    public function test_cannot_edit_service_from_another_clinic(): void
    {
        [$clinic1, $user1] = $this->createAuthenticatedUser();
        $clinic2 = Clinic::factory()->create();
        $serviceFromOtherClinic = Service::factory()->forClinic($clinic2)->create();

        $response = $this->actingAs($user1)->put(route('admin.services.update', $serviceFromOtherClinic), [
            'name' => 'Hacked Service',
            'price' => 999,
            'duration_minutes' => 60,
        ]);

        $response->assertStatus(403);
    }

    public function test_cannot_view_service_from_another_clinic(): void
    {
        [$clinic1, $user1] = $this->createAuthenticatedUser();
        $clinic2 = Clinic::factory()->create();
        $serviceFromOtherClinic = Service::factory()->forClinic($clinic2)->create();

        $response = $this->actingAs($user1)->get(route('admin.services.index'));

        $response->assertStatus(200);
        $response->assertDontSee($serviceFromOtherClinic->name);
    }

    public function test_create_service_minimum_duration(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();

        $response = $this->actingAs($user)->post(route('admin.services.store'), [
            'category' => 'Preventivo',
            'name' => 'Limpieza dental',
            'price' => 400,
            'duration_minutes' => 15,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('services', ['name' => 'Limpieza dental']);
    }

    public function test_create_service_zero_price(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();

        $response = $this->actingAs($user)->post(route('admin.services.store'), [
            'category' => 'Promoción',
            'name' => 'Servicio gratuito',
            'price' => 0,
            'duration_minutes' => 30,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('services', ['name' => 'Servicio gratuito', 'price' => 0]);
    }

    public function test_delete_service(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $service = Service::factory()->forClinic($clinic)->create();

        $response = $this->actingAs($user)->delete(route('admin.services.destroy', $service));

        $response->assertRedirect();
        $this->assertModelMissing($service);
    }

    public function test_cannot_delete_service_from_another_clinic(): void
    {
        [$clinic1, $user1] = $this->createAuthenticatedUser();
        $clinic2 = Clinic::factory()->create();
        $serviceFromOtherClinic = Service::factory()->forClinic($clinic2)->create();

        $response = $this->actingAs($user1)->delete(route('admin.services.destroy', $serviceFromOtherClinic));

        $response->assertStatus(403);
    }
}
