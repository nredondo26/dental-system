<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:inventory.manage');
    }

    public function index()
    {
        $items = InventoryItem::where('clinic_id', auth()->user()->clinic_id)
            ->orderBy('name')
            ->paginate(15);

        $lowStock = InventoryItem::where('clinic_id', auth()->user()->clinic_id)
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('name')
            ->get();

        return view('admin.inventory.index', compact('items', 'lowStock'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:200',
            'category'    => 'nullable|string|max:100',
            'unit'        => 'nullable|string|max:30',
            'stock'       => 'required|integer|min:0',
            'min_stock'   => 'required|integer|min:0',
            'unit_cost'   => 'nullable|numeric|min:0',
            'supplier'    => 'nullable|string|max:150',
            'expiry_date' => 'nullable|date',
        ]);

        $data['clinic_id'] = auth()->user()->clinic_id;
        InventoryItem::create($data);

        return back()->with('success', __('messages.item_created'));
    }

    public function update(Request $request, InventoryItem $inventory)
    {
        abort_unless($inventory->clinic_id === auth()->user()->clinic_id, 403);

        $data = $request->validate([
            'name'        => 'required|string|max:200',
            'category'    => 'nullable|string|max:100',
            'unit'        => 'nullable|string|max:30',
            'stock'       => 'required|integer|min:0',
            'min_stock'   => 'required|integer|min:0',
            'unit_cost'   => 'nullable|numeric|min:0',
            'supplier'    => 'nullable|string|max:150',
            'expiry_date' => 'nullable|date',
        ]);

        $inventory->update($data);
        return back()->with('success', __('messages.item_updated'));
    }

    public function destroy(InventoryItem $inventory)
    {
        abort_unless($inventory->clinic_id === auth()->user()->clinic_id, 403);
        $inventory->delete();
        return back()->with('success', __('messages.item_deleted'));
    }
}
