<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\ClinicalRecord;
use Illuminate\Http\Request;

class OdontogramApiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function show(Patient $patient)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        $record = $patient->clinicalRecord;
        if (!$record) {
            return response()->json(['teeth' => []]);
        }
        return response()->json(['teeth' => $record->odontogram()->orderBy('tooth_number')->get()]);
    }

    public function update(Request $request, Patient $patient)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);

        $record = $patient->clinicalRecord;
        if (!$record) {
            $record = ClinicalRecord::create([
                'patient_id' => $patient->id,
                'clinic_id'  => auth()->user()->clinic_id,
            ]);
        }

        $data = $request->validate([
            'teeth'                 => 'required|array',
            'teeth.*.tooth_number'  => 'required|integer|min:11|max:48',
            'teeth.*.condition'     => 'nullable|string|max:50',
            'teeth.*.treatment'     => 'nullable|string|max:100',
            'teeth.*.surfaces'      => 'nullable|array',
            'teeth.*.notes'         => 'nullable|string',
        ]);

        $submitted = collect($data['teeth']);
        $toothNumbers = $submitted->pluck('tooth_number');

        if ($submitted->isEmpty()) {
            $record->odontogram()->delete();
        } else {
            $record->odontogram()->whereNotIn('tooth_number', $toothNumbers)->delete();
            foreach ($data['teeth'] as $tooth) {
                $record->odontogram()->updateOrCreate(
                    ['tooth_number' => $tooth['tooth_number']],
                    [
                        'condition' => $tooth['condition'] ?? null,
                        'treatment' => $tooth['treatment'] ?? null,
                        'surfaces'  => $tooth['surfaces'] ?? null,
                        'notes'     => $tooth['notes'] ?? null,
                    ]
                );
            }
        }

        return response()->json(['ok' => true]);
    }
}
