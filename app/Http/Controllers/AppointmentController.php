<?php

namespace App\Http\Controllers;

use App\Mail\AppointmentNotification;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AppointmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:appointments.view')->only(['index', 'show', 'calendar']);
        $this->middleware('permission:appointments.create')->only(['create', 'store']);
        $this->middleware('permission:appointments.edit')->only(['edit', 'update', 'updateStatus']);
        $this->middleware('permission:appointments.delete')->only('destroy');
    }

    public function index(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;
        $appointments = Appointment::with(['patient', 'doctor'])
            ->where('clinic_id', $clinicId)
            ->when($request->date, fn($q, $d) => $q->whereDate('start_at', $d))
            ->when($request->doctor_id, fn($q, $id) => $q->where('doctor_id', $id))
            ->when($request->status, fn($q, $s) => $q->where('status', $s))
            ->orderBy('start_at', 'desc')
            ->paginate(20);

        $doctors = User::where('clinic_id', $clinicId)->role('doctor')->get();
        $patients = Patient::where('clinic_id', $clinicId)->where('active', true)->orderBy('first_name')->get(['id', 'first_name', 'last_name', 'code']);

        return view('appointments.index', compact('appointments', 'doctors', 'patients'));
    }

    public function calendar()
    {
        $clinicId = auth()->user()->clinic_id;
        $doctors = User::where('clinic_id', $clinicId)->role(['doctor', 'admin'])->get();
        $patients = Patient::where('clinic_id', $clinicId)->where('active', true)->orderBy('first_name')->get(['id', 'first_name', 'last_name', 'code']);
        return view('appointments.calendar', compact('doctors', 'patients'));
    }

    public function calendarEvents(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;
        $events = Appointment::with(['patient', 'doctor'])
            ->where('clinic_id', $clinicId)
            ->whereBetween('start_at', [$request->start, $request->end])
            ->get()
            ->map(fn($a) => [
                'id'    => $a->id,
                'title' => $a->patient->full_name . ' - ' . $a->doctor->name,
                'start' => $a->start_at->toIso8601String(),
                'end'   => $a->end_at->toIso8601String(),
                'color' => $a->color ?? '#0d6efd',
                'status'=> $a->status,
                'url'   => route('appointments.show', $a),
            ]);

        return response()->json($events);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'required|exists:patients,id,clinic_id,' . auth()->user()->clinic_id,
            'doctor_id'  => 'required|exists:users,id,clinic_id,' . auth()->user()->clinic_id,
            'start_at'   => 'required|date',
            'end_at'     => 'required|date|after:start_at',
            'title'      => 'nullable|string|max:200',
            'notes'      => 'nullable|string',
            'reason'     => 'nullable|string|max:200',
            'color'      => 'nullable|string|max:7',
        ]);

        $data['clinic_id'] = auth()->user()->clinic_id;
        $appointment = Appointment::create($data);

        if ($appointment->patient->email) {
            \App\Services\ClinicMailService::applyClinicMailConfig($appointment->clinic);
            Mail::to($appointment->patient->email)->queue(
                new AppointmentNotification($appointment, 'confirmed')
            );
        }

        if ($appointment->patient->phone) {
            try {
                app(SmsService::class)->send(
                    $appointment->patient->phone,
                    "Recordatorio: Cita el {$appointment->start_at->format('d/m/Y H:i')} en {$appointment->clinic->name}"
                );
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::warning('SMS failed: ' . $e->getMessage());
            }
        }

        if ($request->wantsJson()) {
            return response()->json($appointment->load('patient', 'doctor'));
        }

        return redirect()->route('appointments.show', $appointment)->with('success', __('messages.appointment_created'));
    }

    public function show(Appointment $appointment)
    {
        abort_unless($appointment->clinic_id === auth()->user()->clinic_id, 403);
        $appointment->load('patient', 'doctor', 'treatments');
        return view('appointments.show', compact('appointment'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        abort_unless($appointment->clinic_id === auth()->user()->clinic_id, 403);
        $data = $request->validate([
            'start_at' => 'required|date',
            'end_at'   => 'required|date|after:start_at',
            'status'   => 'nullable|in:scheduled,confirmed,in_progress,completed,cancelled,no_show',
            'notes'    => 'nullable|string',
        ]);
        $appointment->update($data);

        if ($request->wantsJson()) {
            return response()->json(['ok' => true]);
        }

        return redirect()->route('appointments.show', $appointment)->with('success', __('messages.appointment_updated'));
    }

    public function updateStatus(Request $request, Appointment $appointment)
    {
        abort_unless($appointment->clinic_id === auth()->user()->clinic_id, 403);

        $data = $request->validate([
            'status' => 'required|in:scheduled,confirmed,in_progress,completed,cancelled,no_show',
        ]);

        $appointment->update($data);

        if ($request->wantsJson()) {
            return response()->json(['ok' => true]);
        }

        return back()->with('success', __('messages.appointment_updated'));
    }

    public function destroy(Appointment $appointment)
    {
        abort_unless($appointment->clinic_id === auth()->user()->clinic_id, 403);
        $appointment->delete();
        return redirect()->route('appointments.index')->with('success', __('messages.appointment_deleted'));
    }
}
