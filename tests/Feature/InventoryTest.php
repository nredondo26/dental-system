<?php

namespace Tests\Feature;

use App\Models\Clinic;
use App\Models\InventoryItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryTest extends TestCase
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

    public function test_create_inventory_item(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();

        $response = $this->actingAs($user)->post(route('admin.inventory.store'), [
            'name' => 'Guantes de látex',
            'category' => 'Consumibles',
            'unit' => 'caja',
            'stock' => 50,
            'min_stock' => 10,
            'unit_cost' => 150.50,
            'supplier' => 'Distribuidora Dental SA',
            'expiry_date' => '2026-12-31',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('inventory_items', [
            'clinic_id' => $clinic->id,
            'name' => 'Guantes de látex',
            'stock' => 50,
            'min_stock' => 10,
        ]);
    }

    public function test_list_inventory_items_paginated(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        InventoryItem::factory()->count(5)->forClinic($clinic)->create();

        $response = $this->actingAs($user)->get(route('admin.inventory.index'));

        $response->assertStatus(200);
    }

    public function test_edit_inventory_item(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $item = InventoryItem::factory()->forClinic($clinic)->create([
            'name' => 'Original Name',
            'stock' => 10,
            'min_stock' => 5,
        ]);

        $response = $this->actingAs($user)->put(route('admin.inventory.update', $item), [
            'name' => 'Updated Name',
            'category' => 'Instrumentos',
            'unit' => 'pza',
            'stock' => 20,
            'min_stock' => 8,
            'unit_cost' => 200,
            'supplier' => 'Nuevo Proveedor',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('inventory_items', [
            'id' => $item->id,
            'name' => 'Updated Name',
            'stock' => 20,
            'min_stock' => 8,
        ]);
    }

    public function test_low_stock_detection(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();

        InventoryItem::factory()->forClinic($clinic)->create([
            'name' => 'Item Low Stock',
            'stock' => 3,
            'min_stock' => 5,
        ]);

        InventoryItem::factory()->forClinic($clinic)->create([
            'name' => 'Item Normal Stock',
            'stock' => 20,
            'min_stock' => 5,
        ]);

        $response = $this->actingAs($user)->get(route('admin.inventory.index'));

        $response->assertStatus(200);

        $lowStockItem = InventoryItem::where('name', 'Item Low Stock')->first();
        $this->assertTrue($lowStockItem->isLowStock());

        $normalItem = InventoryItem::where('name', 'Item Normal Stock')->first();
        $this->assertFalse($normalItem->isLowStock());
    }

    public function test_cannot_edit_item_from_another_clinic(): void
    {
        [$clinic1, $user1] = $this->createAuthenticatedUser();
        $clinic2 = Clinic::factory()->create();
        $itemFromOtherClinic = InventoryItem::factory()->forClinic($clinic2)->create();

        $response = $this->actingAs($user1)->put(route('admin.inventory.update', $itemFromOtherClinic), [
            'name' => 'Hacked Item',
            'stock' => 100,
            'min_stock' => 1,
        ]);

        $response->assertStatus(403);
    }

    public function test_delete_inventory_item_soft_delete(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();
        $item = InventoryItem::factory()->forClinic($clinic)->create();

        $response = $this->actingAs($user)->delete(route('admin.inventory.destroy', $item));

        $response->assertRedirect();
        $this->assertSoftDeleted($item);
    }

    public function test_create_item_with_zero_min_stock(): void
    {
        [$clinic, $user] = $this->createAuthenticatedUser();

        $this->actingAs($user)->post(route('admin.inventory.store'), [
            'name' => 'Item sin mínimo',
            'stock' => 100,
            'min_stock' => 0,
            'unit_cost' => 0,
        ]);

        $this->assertDatabaseHas('inventory_items', [
            'name' => 'Item sin mínimo',
            'stock' => 100,
            'min_stock' => 0,
        ]);
    }

    public function test_cannot_delete_item_from_another_clinic(): void
    {
        [$clinic1, $user1] = $this->createAuthenticatedUser();
        $clinic2 = Clinic::factory()->create();
        $itemFromOtherClinic = InventoryItem::factory()->forClinic($clinic2)->create();

        $response = $this->actingAs($user1)->delete(route('admin.inventory.destroy', $itemFromOtherClinic));

        $response->assertStatus(403);
    }
}
