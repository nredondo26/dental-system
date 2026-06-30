<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use App\Models\InventoryMovement;
use Illuminate\Http\Request;

class InventoryApiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        return response()->json(
            InventoryItem::where('clinic_id', auth()->user()->clinic_id)->orderBy('name')->get()
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:200',
            'category'   => 'nullable|string|max:100',
            'unit'       => 'nullable|string|max:30',
            'stock'      => 'required|integer|min:0',
            'min_stock'  => 'required|integer|min:0',
            'unit_cost'  => 'nullable|numeric|min:0',
            'supplier'   => 'nullable|string|max:150',
        ]);

        $data['clinic_id'] = auth()->user()->clinic_id;
        $item = InventoryItem::create($data);

        return response()->json($item, 201);
    }

    public function show(InventoryItem $inventory)
    {
        abort_unless($inventory->clinic_id === auth()->user()->clinic_id, 403);
        return response()->json($inventory);
    }

    public function update(Request $request, InventoryItem $inventory)
    {
        abort_unless($inventory->clinic_id === auth()->user()->clinic_id, 403);

        $data = $request->validate([
            'name'       => 'required|string|max:200',
            'category'   => 'nullable|string|max:100',
            'unit'       => 'nullable|string|max:30',
            'stock'      => 'required|integer|min:0',
            'min_stock'  => 'required|integer|min:0',
            'unit_cost'  => 'nullable|numeric|min:0',
            'supplier'   => 'nullable|string|max:150',
        ]);

        $inventory->update($data);
        return response()->json($inventory);
    }

    public function destroy(InventoryItem $inventory)
    {
        abort_unless($inventory->clinic_id === auth()->user()->clinic_id, 403);
        $inventory->delete();
        return response()->json(['message' => 'Deleted'], 200);
    }

    public function movements(InventoryItem $inventory)
    {
        abort_unless($inventory->clinic_id === auth()->user()->clinic_id, 403);
        return response()->json(
            InventoryMovement::where('inventory_item_id', $inventory->id)
                ->with('user')
                ->orderByDesc('created_at')
                ->get()
        );
    }
}
