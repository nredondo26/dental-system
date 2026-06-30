<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;

class PatientController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:patients.view')->only(['index', 'show']);
        $this->middleware('permission:patients.create')->only(['create', 'store']);
        $this->middleware('permission:patients.edit')->only(['edit', 'update']);
        $this->middleware('permission:patients.delete')->only('destroy');
    }

    public function index(Request $request)
    {
        $patients = Patient::where('clinic_id', auth()->user()->clinic_id)
            ->when($request->search, fn($q, $s) =>
                $q->where(fn($q) =>
                    $q->where('first_name', 'like', "%$s%")
                      ->orWhere('last_name', 'like', "%$s%")
                      ->orWhere('email', 'like', "%$s%")
                      ->orWhere('phone', 'like', "%$s%")
                      ->orWhere('code', 'like', "%$s%")
                )
            )
            ->orderBy('last_name')
            ->paginate(20)
            ->withQueryString();

        return view('patients.index', compact('patients'));
    }

    public function create()
    {
        return view('patients.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'nullable|email|max:150',
            'phone'      => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'gender'     => 'nullable|in:male,female,other',
            'blood_type' => 'nullable|string|max:5',
            'address'         => 'nullable|string',
            'document_type'   => 'nullable|in:CC,NIT,CE,PP,TI',
            'document_number' => 'nullable|string|max:20',
            'dv'              => 'nullable|string|max:5',
            'regime'          => 'nullable|in:simplificado,comun,no_responsable',
        ]);

        $data['clinic_id'] = auth()->user()->clinic_id;
        $data['code'] = 'PAC-' . str_pad(Patient::where('clinic_id', $data['clinic_id'])->count() + 1, 5, '0', STR_PAD_LEFT);

        $patient = Patient::create($data);

        return redirect()->route('patients.show', $patient)->with('success', __('messages.patient_created'));
    }

    public function show(Patient $patient)
    {
        $this->authorizeClinic($patient);
        $patient->load(['clinicalRecord.odontogram', 'appointments' => fn($q) => $q->orderByDesc('start_at')->limit(5), 'treatments' => fn($q) => $q->orderByDesc('performed_at')->limit(10), 'invoices']);
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        $this->authorizeClinic($patient);
        return view('patients.edit', compact('patient'));
    }

    public function update(Request $request, Patient $patient)
    {
        $this->authorizeClinic($patient);

        $data = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'nullable|email|max:150',
            'phone'      => 'nullable|string|max:20',
            'birth_date' => 'nullable|date',
            'gender'     => 'nullable|in:male,female,other',
            'blood_type' => 'nullable|string|max:5',
            'address'    => 'nullable|string',
            'occupation' => 'nullable|string|max:100',
            'insurance_company' => 'nullable|string|max:150',
            'insurance_number'  => 'nullable|string|max:50',
            'notes'      => 'nullable|string',
            'document_type'   => 'nullable|in:CC,NIT,CE,PP,TI',
            'document_number' => 'nullable|string|max:20',
            'dv'              => 'nullable|string|max:5',
            'regime'          => 'nullable|in:simplificado,comun,no_responsable',
        ]);

        $patient->update($data);

        return redirect()->route('patients.show', $patient)->with('success', __('messages.patient_updated'));
    }

    public function destroy(Patient $patient)
    {
        $this->authorizeClinic($patient);
        $patient->delete();
        return redirect()->route('patients.index')->with('success', __('messages.patient_deleted'));
    }

    private function authorizeClinic(Patient $patient): void
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
    }
}
