<?php

namespace Tests\Unit;

use App\Models\Clinic;
use App\Models\InventoryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryItemTest extends TestCase
{
    use RefreshDatabase;

    private Clinic $clinic;

    protected function setUp(): void
    {
        parent::setUp();
        $this->clinic = Clinic::factory()->create();
    }

    public function test_is_low_stock_returns_true_when_stock_equals_min_stock(): void
    {
        $item = InventoryItem::factory()->create([
            'clinic_id' => $this->clinic->id,
            'stock' => 5,
            'min_stock' => 5,
        ]);

        $this->assertTrue($item->isLowStock());
    }

    public function test_is_low_stock_returns_true_when_stock_below_min_stock(): void
    {
        $item = InventoryItem::factory()->create([
            'clinic_id' => $this->clinic->id,
            'stock' => 2,
            'min_stock' => 5,
        ]);

        $this->assertTrue($item->isLowStock());
    }

    public function test_is_low_stock_returns_false_when_stock_above_min_stock(): void
    {
        $item = InventoryItem::factory()->create([
            'clinic_id' => $this->clinic->id,
            'stock' => 10,
            'min_stock' => 5,
        ]);

        $this->assertFalse($item->isLowStock());
    }

    public function test_is_low_stock_returns_false_when_stock_greatly_exceeds_min_stock(): void
    {
        $item = InventoryItem::factory()->create([
            'clinic_id' => $this->clinic->id,
            'stock' => 100,
            'min_stock' => 5,
        ]);

        $this->assertFalse($item->isLowStock());
    }

    public function test_is_low_stock_zero_stock(): void
    {
        $item = InventoryItem::factory()->create([
            'clinic_id' => $this->clinic->id,
            'stock' => 0,
            'min_stock' => 5,
        ]);

        $this->assertTrue($item->isLowStock());
    }

    public function test_soft_delete_works(): void
    {
        $item = InventoryItem::factory()->create([
            'clinic_id' => $this->clinic->id,
        ]);

        $item->delete();

        $this->assertSoftDeleted($item);
        $this->assertNull(InventoryItem::find($item->id));
        $this->assertNotNull(InventoryItem::withTrashed()->find($item->id));
    }
}
