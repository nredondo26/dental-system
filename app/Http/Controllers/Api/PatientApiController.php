<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PatientResource;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PatientApiController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Patient::class, 'patient');
    }

    public function index(Request $request): AnonymousResourceCollection
    {
        $patients = Patient::where('clinic_id', auth()->user()->clinic_id)
            ->when($request->search, fn($q, $v) => $q->where(function ($q) use ($v) {
                $q->where('first_name', 'like', "%{$v}%")
                  ->orWhere('last_name', 'like', "%{$v}%")
                  ->orWhere('email', 'like', "%{$v}%")
                  ->orWhere('phone', 'like', "%{$v}%")
                  ->orWhere('code', 'like', "%{$v}%");
            }))
            ->when($request->active, fn($q, $v) => $q->where('active', filter_var($v, FILTER_VALIDATE_BOOLEAN)))
            ->orderBy('first_name')
            ->paginate($request->per_page ?? 20);

        return PatientResource::collection($patients);
    }

    public function show(Patient $patient): PatientResource
    {
        $this->authorize('view', $patient);

        return new PatientResource($patient);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:patients,email',
            'phone' => 'nullable|string|max:50',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|string|in:male,female,other',
            'blood_type' => 'nullable|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'phone_emergency' => 'nullable|string|max:50',
            'insurance_company' => 'nullable|string|max:255',
            'insurance_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $validated['clinic_id'] = auth()->user()->clinic_id;
        $validated['code'] = Patient::generateCode($validated['clinic_id']);

        $patient = Patient::create($validated);

        return response()->json(new PatientResource($patient), 201);
    }

    public function update(Request $request, Patient $patient): JsonResponse
    {
        $validated = $request->validate([
            'first_name' => 'sometimes|string|max:255',
            'last_name' => 'sometimes|string|max:255',
            'email' => 'nullable|email|max:255|unique:patients,email,' . $patient->id,
            'phone' => 'nullable|string|max:50',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|string|in:male,female,other',
            'blood_type' => 'nullable|string|in:A+,A-,B+,B-,AB+,AB-,O+,O-',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'phone_emergency' => 'nullable|string|max:50',
            'insurance_company' => 'nullable|string|max:255',
            'insurance_number' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:1000',
            'active' => 'sometimes|boolean',
        ]);

        $patient->update($validated);

        return response()->json(new PatientResource($patient));
    }

    public function destroy(Patient $patient): JsonResponse
    {
        $patient->update(['active' => false]);

        return response()->json(['message' => __('Patient deactivated.')]);
    }
}
