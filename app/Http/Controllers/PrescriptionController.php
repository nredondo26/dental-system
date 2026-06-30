<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:prescriptions.create')->only(['create', 'store']);
        $this->middleware('permission:prescriptions.view')->only(['index', 'show']);
    }

    public function index(Patient $patient)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        $prescriptions = $patient->prescriptions()->with('doctor', 'items')->orderByDesc('prescribed_at')->paginate(10);
        return view('prescriptions.index', compact('patient', 'prescriptions'));
    }

    public function create(Patient $patient)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        $doctors = User::where('clinic_id', $patient->clinic_id)->role('doctor')->get();
        return view('prescriptions.form', compact('patient', 'doctors'));
    }

    public function store(Request $request, Patient $patient)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);

        $data = $request->validate([
            'doctor_id'    => 'required|exists:users,id',
            'prescribed_at' => 'required|date',
            'diagnosis'    => 'nullable|string',
            'notes'        => 'nullable|string',
            'items'                     => 'required|array|min:1',
            'items.*.medication_id'    => 'nullable|exists:medications,id',
            'items.*.medication_text'  => 'nullable|string|max:200',
            'items.*.medication'       => 'nullable|string|max:200',
            'items.*.dosage'           => 'required|string|max:100',
            'items.*.frequency'        => 'required|string|max:100',
            'items.*.duration'         => 'required|string|max:100',
            'items.*.instructions'     => 'nullable|string',
        ]);

        $prescription = Prescription::create([
            'clinic_id'    => $patient->clinic_id,
            'patient_id'   => $patient->id,
            'doctor_id'    => $data['doctor_id'],
            'prescribed_at' => $data['prescribed_at'],
            'diagnosis'    => $data['diagnosis'] ?? null,
            'notes'        => $data['notes'] ?? null,
        ]);

        foreach ($data['items'] as $item) {
            $prescription->items()->create([
                'medication_id' => $item['medication_id'] ?? null,
                'medication'    => $item['medication_text'] ?? $item['medication'] ?? '',
                'dosage'        => $item['dosage'],
                'frequency'     => $item['frequency'],
                'duration'      => $item['duration'],
                'instructions'  => $item['instructions'] ?? null,
            ]);
        }

        return redirect()->route('patients.prescriptions.show', [$patient, $prescription])
            ->with('success', __('messages.prescription_created'));
    }

    public function show(Patient $patient, Prescription $prescription)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        abort_unless($prescription->patient_id === $patient->id, 404);
        $prescription->load('doctor', 'items');
        return view('prescriptions.show', compact('patient', 'prescription'));
    }

    public function pdf(Patient $patient, Prescription $prescription)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        abort_unless($prescription->patient_id === $patient->id, 404);
        $prescription->load('doctor', 'items', 'patient');
        $clinic = auth()->user()->clinic;
        $pdf = Pdf::loadView('prescriptions.pdf', compact('prescription', 'clinic'));
        return $pdf->download("receta-{$prescription->id}.pdf");
    }

    public function destroy(Patient $patient, Prescription $prescription)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        abort_unless($prescription->patient_id === $patient->id, 404);
        $prescription->delete();
        return redirect()->route('patients.prescriptions.index', $patient)
            ->with('success', __('messages.prescription_deleted'));
    }
}
