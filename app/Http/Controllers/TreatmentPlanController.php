<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\TreatmentPlan;
use App\Models\Treatment;
use App\Models\User;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class TreatmentPlanController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:treatments.view')->only(['index', 'show']);
        $this->middleware('permission:treatments.create')->only(['create', 'store']);
        $this->middleware('permission:treatments.edit')->only(['edit', 'update']);
        $this->middleware('permission:treatments.delete')->only('destroy');
    }

    public function index(Patient $patient)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        $plans = $patient->treatmentPlans()->with('doctor')->orderByDesc('created_at')->paginate(10);
        return view('treatment_plans.index', compact('patient', 'plans'));
    }

    public function create(Patient $patient)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        $doctors = User::where('clinic_id', $patient->clinic_id)->role('doctor')->get();
        return view('treatment_plans.form', compact('patient', 'doctors'));
    }

    public function store(Request $request, Patient $patient)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);

        $data = $request->validate([
            'title'       => 'required|string|max:200',
            'description' => 'nullable|string',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'doctor_id'   => 'required|exists:users,id',
            'status'      => 'required|in:draft,active,completed,cancelled',
            'total'       => 'nullable|numeric|min:0',
        ]);

        $data['clinic_id'] = $patient->clinic_id;
        $data['patient_id'] = $patient->id;

        TreatmentPlan::create($data);

        return redirect()->route('patients.treatment_plans.index', $patient)
            ->with('success', __('messages.treatment_plan_created'));
    }

    public function show(Patient $patient, TreatmentPlan $treatmentPlan)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        abort_unless($treatmentPlan->patient_id === $patient->id, 404);
        $treatmentPlan->load('doctor', 'treatments.service');
        return view('treatment_plans.show', compact('patient', 'treatmentPlan'));
    }

    public function edit(Patient $patient, TreatmentPlan $treatmentPlan)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        abort_unless($treatmentPlan->patient_id === $patient->id, 404);
        $doctors = User::where('clinic_id', $patient->clinic_id)->role('doctor')->get();
        return view('treatment_plans.form', compact('patient', 'treatmentPlan', 'doctors'));
    }

    public function update(Request $request, Patient $patient, TreatmentPlan $treatmentPlan)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        abort_unless($treatmentPlan->patient_id === $patient->id, 404);

        $data = $request->validate([
            'title'       => 'required|string|max:200',
            'description' => 'nullable|string',
            'start_date'  => 'nullable|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'doctor_id'   => 'required|exists:users,id',
            'status'      => 'required|in:draft,active,completed,cancelled',
            'total'       => 'nullable|numeric|min:0',
        ]);

        $treatmentPlan->update($data);

        return redirect()->route('patients.treatment_plans.show', [$patient, $treatmentPlan])
            ->with('success', __('messages.treatment_plan_updated'));
    }

    public function destroy(Patient $patient, TreatmentPlan $treatmentPlan)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        abort_unless($treatmentPlan->patient_id === $patient->id, 404);
        $treatmentPlan->delete();
        return redirect()->route('patients.treatment_plans.index', $patient)
            ->with('success', __('messages.treatment_plan_deleted'));
    }

    public function pdf(Patient $patient, TreatmentPlan $treatmentPlan)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        abort_unless($treatmentPlan->patient_id === $patient->id, 404);
        $treatmentPlan->load('doctor', 'treatments.service');
        $clinic = auth()->user()->clinic;
        $pdf = Pdf::loadView('treatment_plans.pdf', compact('patient', 'treatmentPlan', 'clinic'));
        return $pdf->download("plan-tratamiento-{$treatmentPlan->id}.pdf");
    }

    public function addTreatment(Request $request, Patient $patient, TreatmentPlan $treatmentPlan)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        abort_unless($treatmentPlan->patient_id === $patient->id, 404);

        $data = $request->validate([
            'service_id'    => 'required|exists:services,id',
            'name'          => 'required|string|max:200',
            'tooth_number'  => 'nullable|string|max:10',
            'surface'       => 'nullable|string|max:10',
            'price'         => 'required|numeric|min:0',
            'discount'      => 'nullable|numeric|min:0',
            'status'        => 'required|in:pending,in_progress,completed,cancelled',
            'notes'         => 'nullable|string',
        ]);

        $data['clinic_id'] = $patient->clinic_id;
        $data['patient_id'] = $patient->id;
        $data['doctor_id'] = $treatmentPlan->doctor_id;
        $data['treatment_plan_id'] = $treatmentPlan->id;
        $data['performed_at'] = now();

        $treatment = Treatment::create($data);

        $treatmentPlan->increment('total', $treatment->total);

        return back()->with('success', __('messages.treatment_added_to_plan'));
    }

    public function removeTreatment(Patient $patient, TreatmentPlan $treatmentPlan, Treatment $treatment)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        abort_unless($treatmentPlan->patient_id === $patient->id, 404);
        abort_unless($treatment->treatment_plan_id === $treatmentPlan->id, 404);

        $treatmentPlan->decrement('total', $treatment->total);
        $treatment->delete();

        return back()->with('success', __('messages.treatment_removed_from_plan'));
    }

    public function acceptPlan(Patient $patient, TreatmentPlan $treatmentPlan)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        abort_unless($treatmentPlan->patient_id === $patient->id, 404);
        $treatmentPlan->update(['status' => 'active']);
        return back()->with('success', __('messages.treatment_plan_accepted'));
    }

    public function rejectPlan(Request $request, Patient $patient, TreatmentPlan $treatmentPlan)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        abort_unless($treatmentPlan->patient_id === $patient->id, 404);
        $treatmentPlan->update(['status' => 'cancelled']);
        return back()->with('success', __('messages.treatment_plan_rejected'));
    }

    public function convertToInvoice(Patient $patient, TreatmentPlan $treatmentPlan)
    {
        abort_unless($patient->clinic_id === auth()->user()->clinic_id, 403);
        abort_unless($treatmentPlan->patient_id === $patient->id, 404);

        $treatmentPlan->load('treatments');

        $invoice = Invoice::create([
            'clinic_id'       => $patient->clinic_id,
            'patient_id'      => $patient->id,
            'invoice_number'  => Invoice::generateNumber($patient->clinic_id),
            'issue_date'      => now(),
            'due_date'        => now()->addDays(30),
            'subtotal'        => $treatmentPlan->total,
            'tax_rate'        => 0,
            'tax_amount'      => 0,
            'discount'        => 0,
            'total'           => $treatmentPlan->total,
            'status'          => 'sent',
            'notes'           => __('invoices.from_plan') . ": {$treatmentPlan->title}",
        ]);

        foreach ($treatmentPlan->treatments as $treatment) {
            $invoice->items()->create([
                'description' => $treatment->name,
                'quantity'    => 1,
                'unit_price'  => $treatment->price,
                'total'       => $treatment->total,
            ]);
        }

        return redirect()->route('invoices.show', $invoice)
            ->with('success', __('messages.invoice_created_from_plan'));
    }
}
