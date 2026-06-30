<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medication;
use Illuminate\Http\Request;

class MedicationController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.services')->except(['search']);
    }

    public function index()
    {
        $medications = Medication::where('clinic_id', auth()->user()->clinic_id)
            ->orderBy('category')->orderBy('name')
            ->paginate(20);

        return view('admin.medications.index', compact('medications'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:200',
            'generic_name'  => 'nullable|string|max:200',
            'presentation'  => 'nullable|string|max:200',
            'category'      => 'nullable|string|max:100',
            'unit'          => 'nullable|string|max:30',
            'unit_cost'     => 'nullable|numeric|min:0',
            'notes'         => 'nullable|string',
            'active'        => 'boolean',
        ]);

        $data['clinic_id'] = auth()->user()->clinic_id;
        $data['unit'] ??= 'pzas';
        Medication::create($data);

        return back()->with('success', __('medications.created'));
    }

    public function update(Request $request, Medication $medication)
    {
        abort_unless($medication->clinic_id === auth()->user()->clinic_id, 403);

        $data = $request->validate([
            'name'          => 'required|string|max:200',
            'generic_name'  => 'nullable|string|max:200',
            'presentation'  => 'nullable|string|max:200',
            'category'      => 'nullable|string|max:100',
            'unit'          => 'nullable|string|max:30',
            'unit_cost'     => 'nullable|numeric|min:0',
            'notes'         => 'nullable|string',
            'active'        => 'boolean',
        ]);

        $data['unit'] ??= 'pzas';
        $data['active'] = $request->boolean('active');
        $medication->update($data);

        return back()->with('success', __('medications.updated'));
    }

    public function destroy(Medication $medication)
    {
        abort_unless($medication->clinic_id === auth()->user()->clinic_id, 403);
        $medication->delete();
        return back()->with('success', __('medications.deleted'));
    }

    public function search(Request $request)
    {
        $q = $request->get('q');
        $medications = Medication::where('clinic_id', auth()->user()->clinic_id)
            ->where('active', true)
            ->where(function ($query) use ($q) {
                $query->where('name', 'like', "%{$q}%")
                      ->orWhere('generic_name', 'like', "%{$q}%");
            })
            ->orderBy('name')
            ->limit(15)
            ->get(['id', 'name', 'generic_name', 'presentation', 'category', 'unit_cost', 'unit']);

        return response()->json($medications);
    }
}
