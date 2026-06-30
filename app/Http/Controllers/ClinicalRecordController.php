<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\ClinicalRecord;
use App\Models\Odontogram;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ClinicalRecordController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:clinical_records.view')->only('show');
        $this->middleware('permission:clinical_records.edit')->only(['edit', 'update', 'updateOdontogram']);
    }

    public function show(Patient $patient)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        $record = $patient->clinicalRecord ?? new ClinicalRecord();
        $record->load('odontogram', 'images');
        return view('clinical_records.show', compact('patient', 'record'));
    }

    public function edit(Patient $patient)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        $record = $patient->clinicalRecord ?? new ClinicalRecord();
        return view('clinical_records.edit', compact('patient', 'record'));
    }

    public function update(Request $request, Patient $patient)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);

        $data = $request->validate([
            'has_allergies'           => 'boolean',
            'allergies_detail'        => 'nullable|string',
            'under_medical_treatment' => 'boolean',
            'medical_treatment_detail'=> 'nullable|string',
            'takes_medications'       => 'boolean',
            'medications_detail'      => 'nullable|string',
            'has_hypertension'        => 'boolean',
            'has_diabetes'            => 'boolean',
            'has_heart_disease'       => 'boolean',
            'has_coagulopathy'        => 'boolean',
            'has_hepatitis'           => 'boolean',
            'has_hiv'                 => 'boolean',
            'is_pregnant'             => 'boolean',
            'is_smoker'               => 'boolean',
            'is_alcoholic'            => 'boolean',
            'other_conditions'        => 'nullable|string',
            'dental_history'          => 'nullable|string',
            'had_dental_surgery'      => 'boolean',
            'had_orthodontics'        => 'boolean',
            'grinds_teeth'            => 'boolean',
            'chief_complaint'         => 'nullable|string',
            'extraoral_exam'          => 'nullable|string',
            'intraoral_exam'          => 'nullable|string',
            'gum_condition'           => 'nullable|string',
            'tongue_condition'        => 'nullable|string',
        ]);

        $data['clinic_id'] = auth()->user()->clinic_id;
        $data['patient_id'] = $patient->id;

        // Convertir checkboxes ausentes a false
        foreach (['has_allergies','under_medical_treatment','takes_medications','has_hypertension',
                  'has_diabetes','has_heart_disease','has_coagulopathy','has_hepatitis','has_hiv',
                  'is_pregnant','is_smoker','is_alcoholic','had_dental_surgery','had_orthodontics','grinds_teeth'] as $bool) {
            $data[$bool] = $request->boolean($bool);
        }

        $patient->clinicalRecord
            ? $patient->clinicalRecord->update($data)
            : ClinicalRecord::create($data);

        return redirect()->route('patients.clinical_record.show', $patient)->with('success', __('messages.record_updated'));
    }

    public function storeImage(Request $request, Patient $patient)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        $request->validate(['image' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240', 'type' => 'required|in:xray,photo,intraoral', 'description' => 'nullable|string']);

        $path = $request->file('image')->store("clinics/{$patient->clinic_id}/patients/{$patient->id}", 'public');

        $patient->clinicalRecord->images()->create([
            'type' => $request->type,
            'path' => $path,
            'description' => $request->description,
            'taken_at' => now(),
        ]);

        return back()->with('success', __('messages.image_uploaded'));
    }

    public function updateOdontogram(Request $request, Patient $patient)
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
            // Si enviaron array vacío, limpiamos todo
            $record->odontogram()->delete();
        } else {
            // Eliminar dientes que ya no están en el envío
            $record->odontogram()->whereNotIn('tooth_number', $toothNumbers)->delete();

            // Upsert: actualiza si existe, crea si no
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

    public function pdf(Patient $patient)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        $record = $patient->clinicalRecord ?? new ClinicalRecord();
        $record->load('odontogram', 'images');
        $clinic = auth()->user()->clinic;
        $pdf = Pdf::loadView('clinical_records.pdf', compact('patient', 'record', 'clinic'));
        return $pdf->download("historia-clinica-{$patient->id}.pdf");
    }
}
