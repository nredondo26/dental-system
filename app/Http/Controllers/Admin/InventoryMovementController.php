<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;

class InventoryMovementController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:inventory.manage');
    }

    public function index(InventoryItem $inventory)
    {
        abort_unless($inventory->clinic_id === auth()->user()->clinic_id, 403);

        $movements = InventoryMovement::where('inventory_item_id', $inventory->id)
            ->with('user')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.inventory.movements', compact('inventory', 'movements'));
    }

    public function store(Request $request, InventoryItem $inventory)
    {
        abort_unless($inventory->clinic_id === auth()->user()->clinic_id, 403);

        $data = $request->validate([
            'type'     => 'required|in:in,out,adjustment',
            'quantity' => 'required|integer|min:1',
            'reason'   => 'nullable|string|max:200',
            'notes'    => 'nullable|string',
        ]);

        $stockBefore = $inventory->stock;

        match ($data['type']) {
            'in'         => $inventory->increment('stock', $data['quantity']),
            'out'        => $inventory->decrement('stock', $data['quantity']),
            'adjustment' => $inventory->update(['stock' => $data['quantity']]),
        };

        $inventory->refresh();

        $movement = InventoryMovement::create([
            'clinic_id'         => $inventory->clinic_id,
            'inventory_item_id' => $inventory->id,
            'user_id'           => auth()->id(),
            'type'              => $data['type'],
            'quantity'          => $data['quantity'],
            'stock_before'      => $stockBefore,
            'stock_after'       => $inventory->stock,
            'reason'            => $data['reason'] ?? null,
            'notes'             => $data['notes'] ?? null,
        ]);

        $inventory->update(['last_movement_id' => $movement->id]);

        return back()->with('success', __('messages.movement_registered'));
    }
}
