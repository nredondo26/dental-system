<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;

class PatientPortalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:patient');
    }

    public function dashboard()
    {
        $patient = $this->getPatientRecord();
        if (!$patient) {
            return view('portal.no_record');
        }

        $nextAppointment = Appointment::where('patient_id', $patient->id)
            ->whereIn('status', ['scheduled', 'confirmed'])
            ->where('start_at', '>=', now())
            ->orderBy('start_at')
            ->first();

        $appointments = Appointment::where('patient_id', $patient->id)
            ->orderByDesc('start_at')
            ->limit(10)
            ->get();

        $doctors = User::where('clinic_id', $patient->clinic_id)
            ->role('doctor')
            ->get();

        return view('portal.dashboard', compact('patient', 'nextAppointment', 'appointments', 'doctors'));
    }

    public function appointments()
    {
        $patient = $this->getPatientRecord();
        if (!$patient) {
            return view('portal.no_record');
        }

        $appointments = Appointment::with('doctor')
            ->where('patient_id', $patient->id)
            ->orderByDesc('start_at')
            ->paginate(15);

        return view('portal.appointments', compact('patient', 'appointments'));
    }

    public function bookForm()
    {
        $patient = $this->getPatientRecord();
        if (!$patient) {
            return view('portal.no_record');
        }

        $doctors = User::where('clinic_id', $patient->clinic_id)
            ->role('doctor')
            ->get();

        return view('portal.book', compact('patient', 'doctors'));
    }

    public function bookStore(Request $request)
    {
        $patient = $this->getPatientRecord();
        if (!$patient) {
            return back()->withErrors(['email' => __('portal.no_patient_record')]);
        }

        $data = $request->validate([
            'doctor_id'  => 'required|exists:users,id',
            'preferred_date' => 'required|date|after_or_equal:today',
            'preferred_time' => 'nullable|string|max:10',
            'reason'     => 'nullable|string|max:300',
        ]);

        // Crear cita como "solicitada" con estado scheduled
        $preferredTime = $data['preferred_time'] ?? null;
        Appointment::create([
            'clinic_id' => $patient->clinic_id,
            'patient_id' => $patient->id,
            'doctor_id' => $data['doctor_id'],
            'start_at'  => $data['preferred_date'] . ' ' . ($preferredTime ?? '09:00') . ':00',
            'end_at'    => $data['preferred_date'] . ' ' . ($preferredTime ? date('H:i', strtotime($preferredTime . ' +30 minutes')) : '09:30') . ':00',
            'title'     => 'Solicitud portal - ' . ($data['reason'] ?? 'Consulta'),
            'reason'    => $data['reason'] ?? null,
            'status'    => 'scheduled',
        ]);

        return redirect()->route('portal.dashboard')
            ->with('success', __('portal.request_sent'));
    }

    public function profile()
    {
        $patient = $this->getPatientRecord();
        if (!$patient) {
            return view('portal.no_record');
        }

        return view('portal.profile', compact('patient'));
    }

    public function cancelAppointment(Request $request, Appointment $appointment)
    {
        $patient = $this->getPatientRecord();
        if (!$patient) return redirect()->route('portal.dashboard')->withErrors(['email' => __('portal.no_patient_record')]);

        $this->abortUnlessOwnsAppointment($appointment, $patient);

        if (!in_array($appointment->status, ['scheduled', 'confirmed'])) {
            return back()->withErrors(['status' => 'Solo puedes cancelar citas programadas o confirmadas.']);
        }

        $request->validate(['reason' => 'nullable|string|max:500']);

        $appointment->update([
            'status' => 'cancelled',
            'notes'  => $request->reason ? ($appointment->notes ? $appointment->notes . "\n" : '') . 'Cancelado por paciente: ' . $request->reason : $appointment->notes,
        ]);

        return redirect()->route('portal.dashboard')->with('success', __('portal.appointments_cancelled'));
    }

    public function rescheduleForm(Appointment $appointment)
    {
        $patient = $this->getPatientRecord();
        if (!$patient) return redirect()->route('portal.dashboard')->withErrors(['email' => __('portal.no_patient_record')]);

        $this->abortUnlessOwnsAppointment($appointment, $patient);

        if (!in_array($appointment->status, ['scheduled', 'confirmed'])) {
            return back()->withErrors(['status' => 'Solo puedes reagendar citas programadas o confirmadas.']);
        }

        $doctors = User::where('clinic_id', $patient->clinic_id)->role('doctor')->get();

        return view('portal.reschedule', compact('appointment', 'patient', 'doctors'));
    }

    public function rescheduleUpdate(Request $request, Appointment $appointment)
    {
        $patient = $this->getPatientRecord();
        if (!$patient) return redirect()->route('portal.dashboard')->withErrors(['email' => __('portal.no_patient_record')]);

        $this->abortUnlessOwnsAppointment($appointment, $patient);

        if (!in_array($appointment->status, ['scheduled', 'confirmed'])) {
            return back()->withErrors(['status' => 'Solo puedes reagendar citas programadas o confirmadas.']);
        }

        $data = $request->validate([
            'doctor_id'      => 'required|exists:users,id',
            'preferred_date' => 'required|date|after_or_equal:today',
            'preferred_time' => 'nullable|string|max:10',
            'reason'         => 'nullable|string|max:500',
        ]);

        $preferredTime = $data['preferred_time'] ?? '09:00';
        $appointment->update([
            'doctor_id' => $data['doctor_id'],
            'start_at'  => $data['preferred_date'] . ' ' . $preferredTime . ':00',
            'end_at'    => $data['preferred_date'] . ' ' . date('H:i', strtotime($preferredTime . ' +30 minutes')) . ':00',
            'status'    => 'scheduled',
            'reason'    => $data['reason'] ?? $appointment->reason,
            'notes'     => ($appointment->notes ? $appointment->notes . "\n" : '') . 'Reagendado por paciente.',
        ]);

        return redirect()->route('portal.dashboard')->with('success', __('portal.appointments_rescheduled'));
    }

    private function abortUnlessOwnsAppointment(Appointment $appointment, Patient $patient): void
    {
        if ($appointment->patient_id !== $patient->id || $appointment->clinic_id !== $patient->clinic_id) {
            abort(403);
        }
    }

    private function getPatientRecord(): ?Patient
    {
        $user = auth()->user();
        return Patient::where('email', $user->email)->where('clinic_id', $user->clinic_id)->first();
    }
}
