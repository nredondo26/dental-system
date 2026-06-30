<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class InventoryItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'clinic_id', 'name', 'category', 'unit', 'stock', 'min_stock',
        'unit_cost', 'supplier', 'expiry_date', 'active',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'active'      => 'boolean',
    ];

    public function lastMovement()
    {
        return $this->belongsTo(InventoryMovement::class, 'last_movement_id');
    }

    public function movements()
    {
        return $this->hasMany(InventoryMovement::class, 'inventory_item_id');
    }

    public function isLowStock(): bool
    {
        return $this->stock <= $this->min_stock;
    }
}
