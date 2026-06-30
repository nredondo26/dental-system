<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use Illuminate\Http\Request;

class PrescriptionApiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Patient $patient)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        return response()->json($patient->prescriptions()->with('doctor', 'items')->orderByDesc('prescribed_at')->get());
    }

    public function store(Request $request, Patient $patient)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);

        $data = $request->validate([
            'doctor_id'      => 'required|exists:users,id',
            'prescribed_at'  => 'required|date',
            'diagnosis'      => 'nullable|string',
            'notes'          => 'nullable|string',
            'items'          => 'required|array|min:1',
            'items.*.medication_id' => 'nullable|exists:medications,id',
            'items.*.medication'    => 'required|string|max:200',
            'items.*.dosage'        => 'required|string|max:100',
            'items.*.frequency'     => 'required|string|max:100',
            'items.*.duration'      => 'required|string|max:100',
            'items.*.instructions'  => 'nullable|string',
        ]);

        $prescription = Prescription::create([
            'clinic_id'     => $patient->clinic_id,
            'patient_id'    => $patient->id,
            'doctor_id'     => $data['doctor_id'],
            'prescribed_at' => $data['prescribed_at'],
            'diagnosis'     => $data['diagnosis'] ?? null,
            'notes'         => $data['notes'] ?? null,
        ]);

        foreach ($data['items'] as $item) {
            $prescription->items()->create($item);
        }

        return response()->json($prescription->load('items'), 201);
    }

    public function show(Patient $patient, Prescription $prescription)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        abort_unless($prescription->patient_id === $patient->id, 404);
        return response()->json($prescription->load('doctor', 'items'));
    }

    public function destroy(Patient $patient, Prescription $prescription)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        abort_unless($prescription->patient_id === $patient->id, 404);
        $prescription->delete();
        return response()->json(['message' => 'Deleted'], 200);
    }
}
