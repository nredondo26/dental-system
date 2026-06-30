<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medication;
use Illuminate\Http\Request;

class MedicationApiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index()
    {
        return response()->json(Medication::where('clinic_id', auth()->user()->clinic_id)->orderBy('name')->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => 'required|string|max:200',
            'presentation'  => 'nullable|string|max:100',
            'concentration' => 'nullable|string|max:100',
            'instructions'  => 'nullable|string',
            'active'        => 'boolean',
        ]);

        $data['clinic_id'] = auth()->user()->clinic_id;
        $medication = Medication::create($data);

        return response()->json($medication, 201);
    }

    public function show(Medication $medication)
    {
        abort_unless($medication->clinic_id === auth()->user()->clinic_id, 403);
        return response()->json($medication);
    }

    public function update(Request $request, Medication $medication)
    {
        abort_unless($medication->clinic_id === auth()->user()->clinic_id, 403);

        $data = $request->validate([
            'name'          => 'required|string|max:200',
            'presentation'  => 'nullable|string|max:100',
            'concentration' => 'nullable|string|max:100',
            'instructions'  => 'nullable|string',
            'active'        => 'boolean',
        ]);

        $medication->update($data);
        return response()->json($medication);
    }

    public function destroy(Medication $medication)
    {
        abort_unless($medication->clinic_id === auth()->user()->clinic_id, 403);
        $medication->delete();
        return response()->json(['message' => 'Deleted'], 200);
    }
}
