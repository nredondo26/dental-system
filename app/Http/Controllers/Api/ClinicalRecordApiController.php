<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClinicalRecordResource;
use App\Models\Patient;
use App\Models\ClinicalRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClinicalRecordApiController extends Controller
{
    public function show(Patient $patient): JsonResponse
    {
        $this->authorize('view', $patient);

        $record = $patient->clinicalRecord()
            ->with(['odontogram', 'images'])
            ->first();

        if (! $record) {
            return response()->json(['message' => __('No clinical record found for this patient.')], 404);
        }

        return response()->json(new ClinicalRecordResource($record));
    }

    public function update(Request $request, Patient $patient): JsonResponse
    {
        $this->authorize('update', $patient);

        $record = $patient->clinicalRecord()->firstOrCreate(['clinic_id' => $patient->clinic_id]);

        $validated = $request->validate([
            'has_allergies' => 'sometimes|boolean',
            'allergies_detail' => 'nullable|string|max:500',
            'under_medical_treatment' => 'sometimes|boolean',
            'takes_medications' => 'sometimes|boolean',
            'medications_detail' => 'nullable|string|max:500',
            'has_hypertension' => 'sometimes|boolean',
            'has_diabetes' => 'sometimes|boolean',
            'has_heart_disease' => 'sometimes|boolean',
            'has_coagulopathy' => 'sometimes|boolean',
            'has_hepatitis' => 'sometimes|boolean',
            'has_hiv' => 'sometimes|boolean',
            'is_pregnant' => 'sometimes|boolean',
            'is_smoker' => 'sometimes|boolean',
            'is_alcoholic' => 'sometimes|boolean',
            'other_conditions' => 'nullable|string|max:1000',
            'chief_complaint' => 'nullable|string|max:1000',
            'extraoral_exam' => 'nullable|string|max:2000',
            'intraoral_exam' => 'nullable|string|max:2000',
            'odontogram' => 'sometimes|array',
            'odontogram.*.tooth_number' => 'required_with:odontogram|integer|min:1|max:52',
            'odontogram.*.condition' => 'required_with:odontogram|string|max:100',
            'odontogram.*.treatment' => 'nullable|string|max:100',
            'odontogram.*.surfaces' => 'nullable|string|max:50',
            'odontogram.*.notes' => 'nullable|string|max:500',
        ]);

        $record->update($validated);

        if ($request->has('odontogram')) {
            $record->odontogram()->delete();
            $record->odontogram()->createMany(
                collect($request->odontogram)->map(fn($o) => [
                    'clinic_id' => $patient->clinic_id,
                    ...$o,
                ])->toArray()
            );
        }

        return response()->json(new ClinicalRecordResource($record->load(['odontogram', 'images'])));
    }
}
