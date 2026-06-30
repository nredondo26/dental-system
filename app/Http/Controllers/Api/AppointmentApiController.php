<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AppointmentResource;
use App\Models\Appointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AppointmentApiController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Appointment::class, 'appointment');
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $appointments = Appointment::with(['patient', 'doctor'])
            ->where('clinic_id', auth()->user()->clinic_id)
            ->when($request->date_from, fn($q, $v) => $q->whereDate('start_at', '>=', $v))
            ->when($request->date_to, fn($q, $v) => $q->whereDate('start_at', '<=', $v))
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->when($request->doctor_id, fn($q, $v) => $q->where('doctor_id', $v))
            ->when($request->patient_id, fn($q, $v) => $q->where('patient_id', $v))
            ->orderBy('start_at', 'desc')
            ->paginate($request->per_page ?? 20);

        return AppointmentResource::collection($appointments);
    }

    public function show(Appointment $appointment): AppointmentResource
    {
        $appointment->load(['patient', 'doctor']);

        return new AppointmentResource($appointment);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:users,id',
            'start_at' => 'required|date|after:now',
            'end_at' => 'required|date|after:start_at',
            'title' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'reason' => 'nullable|string|max:500',
            'color' => 'nullable|string|max:7',
        ]);

        $validated['clinic_id'] = auth()->user()->clinic_id;
        $validated['status'] = Appointment::STATUS_SCHEDULED;

        $appointment = Appointment::create($validated);

        return response()->json(new AppointmentResource($appointment->load(['patient', 'doctor'])), 201);
    }

    public function updateStatus(Request $request, Appointment $appointment): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:scheduled,confirmed,in_progress,completed,cancelled,no_show',
        ]);

        $appointment->update($validated);

        return response()->json(new AppointmentResource($appointment->load(['patient', 'doctor'])));
    }
}
