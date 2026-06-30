<?php

namespace App\Http\Controllers;

use App\Models\Treatment;
use App\Models\Patient;
use App\Models\Service;
use Illuminate\Http\Request;

class TreatmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:treatments.create')->only('store');
        $this->middleware('permission:treatments.edit')->only('update');
        $this->middleware('permission:treatments.view')->only(['index', 'show']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id'      => 'required|exists:patients,id,clinic_id,' . auth()->user()->clinic_id,
            'service_id'      => 'nullable|exists:services,id,clinic_id,' . auth()->user()->clinic_id,
            'appointment_id'  => 'nullable|exists:appointments,id,clinic_id,' . auth()->user()->clinic_id,
            'name'            => 'required|string|max:200',
            'description'     => 'nullable|string',
            'tooth_number'    => 'nullable|string|max:10',
            'surface'         => 'nullable|string|max:10',
            'price'           => 'required|numeric|min:0',
            'discount'        => 'nullable|numeric|min:0',
            'performed_at'    => 'required|date',
            'status'          => 'required|in:pending,in_progress,completed,cancelled',
            'notes'           => 'nullable|string',
        ]);

        $data['clinic_id'] = auth()->user()->clinic_id;
        $data['doctor_id'] = auth()->id();

        $treatment = Treatment::create($data);

        return back()->with('success', __('messages.treatment_saved'));
    }
}
