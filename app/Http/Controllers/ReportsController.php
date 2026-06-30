<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\InventoryItem;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Treatment;
use App\Models\User;
use App\Exports\IncomeReportExport;
use App\Exports\PatientsReportExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportsController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:reports.view');
    }

    public function index(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;
        $from = $request->from ?: now()->startOfMonth()->toDateString();
        $to = $request->to ?: now()->toDateString();

        // Ingresos del período
        $revenueData = Payment::where('clinic_id', $clinicId)
            ->whereBetween('payment_date', [$from, $to])
            ->selectRaw('DATE(payment_date) as date, SUM(amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        // Ingresos por doctor
        $revenueByDoctor = Payment::where('payments.clinic_id', $clinicId)
            ->whereBetween('payment_date', [$from, $to])
            ->join('invoices', 'payments.invoice_id', '=', 'invoices.id')
            ->join('patients', 'invoices.patient_id', '=', 'patients.id')
            ->join('treatments', 'patients.id', '=', 'treatments.patient_id')
            ->join('users', 'treatments.doctor_id', '=', 'users.id')
            ->selectRaw('users.name as doctor, SUM(payments.amount) as total')
            ->groupBy('users.name')
            ->orderByDesc('total')
            ->pluck('total', 'doctor');

        // Citas por estado
        $appointmentsByStatus = Appointment::where('clinic_id', $clinicId)
            ->whereBetween('start_at', [$from, $to . ' 23:59:59'])
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        // Servicios más realizados
        $topServices = Treatment::where('treatments.clinic_id', $clinicId)
            ->whereBetween('performed_at', [$from, $to])
            ->join('services', 'treatments.service_id', '=', 'services.id')
            ->selectRaw('services.name, COUNT(*) as count')
            ->groupBy('services.name')
            ->orderByDesc('count')
            ->limit(10)
            ->pluck('count', 'name');

        // Totales
        $totals = [
            'revenue'       => Payment::where('clinic_id', $clinicId)->whereBetween('payment_date', [$from, $to])->sum('amount'),
            'patients'      => Patient::where('clinic_id', $clinicId)->whereBetween('created_at', [$from, $to . ' 23:59:59'])->count(),
            'appointments'  => Appointment::where('clinic_id', $clinicId)->whereBetween('start_at', [$from, $to . ' 23:59:59'])->count(),
            'invoices'      => Invoice::where('clinic_id', $clinicId)->whereBetween('issue_date', [$from, $to])->sum('total'),
        ];

        return view('reports.index', compact(
            'revenueData', 'revenueByDoctor', 'appointmentsByStatus', 'topServices', 'totals', 'from', 'to'
        ));
    }

    public function exportIncome(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;
        $from = $request->from;
        $to = $request->to;

        return Excel::download(
            new IncomeReportExport($clinicId, $from, $to),
            __('reports.export_income_report') . '_' . now()->format('Ymd') . '.xlsx'
        );
    }

    public function agingReport()
    {
        $clinicId = auth()->user()->clinic_id;
        $now = now();

        $invoices = Invoice::with('patient', 'payments')
            ->where('clinic_id', $clinicId)
            ->whereIn('status', ['sent', 'partial', 'overdue'])
            ->where('due_date', '<', $now)
            ->orderBy('due_date')
            ->get()
            ->map(function ($inv) use ($now) {
                $paid = $inv->payments->sum('amount');
                $balance = $inv->total - $paid;
                $daysOverdue = $inv->due_date->diffInDays($now, false);
                $inv->balance = $balance;
                $inv->days_overdue = $daysOverdue > 0 ? $daysOverdue : 0;
                return $inv;
            })
            ->filter(fn($inv) => $inv->balance > 0);

        $buckets = [
            '0_30'  => collect(), '31_60' => collect(),
            '61_90' => collect(), '90_plus' => collect(),
        ];

        foreach ($invoices as $inv) {
            switch (true) {
                case $inv->days_overdue <= 30:  $buckets['0_30']->push($inv); break;
                case $inv->days_overdue <= 60:  $buckets['31_60']->push($inv); break;
                case $inv->days_overdue <= 90:  $buckets['61_90']->push($inv); break;
                default: $buckets['90_plus']->push($inv); break;
            }
        }

        $totals = [];
        foreach ($buckets as $key => $items) {
            $totals[$key] = [
                'count'   => $items->count(),
                'balance' => $items->sum('balance'),
            ];
        }
        $totals['all'] = [
            'count'   => $invoices->count(),
            'balance' => $invoices->sum('balance'),
        ];

        return view('reports.aging', compact('buckets', 'totals'));
    }

    public function doctorProductivity(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;
        $from = $request->from ?: now()->startOfMonth()->toDateString();
        $to = $request->to ?: now()->toDateString();

        $doctors = User::role('doctor')->where('clinic_id', $clinicId)->get();

        $productivity = [];
        foreach ($doctors as $doctor) {
            $treatments = Treatment::where('clinic_id', $clinicId)
                ->where('doctor_id', $doctor->id)
                ->whereBetween('performed_at', [$from, $to])
                ->count();

            $revenue = Payment::where('payments.clinic_id', $clinicId)
                ->whereBetween('payment_date', [$from, $to])
                ->join('invoices', 'payments.invoice_id', '=', 'invoices.id')
                ->join('patients', 'invoices.patient_id', '=', 'patients.id')
                ->join('treatments', function ($j) use ($doctor) {
                    $j->on('treatments.patient_id', '=', 'patients.id')
                      ->where('treatments.doctor_id', '=', $doctor->id);
                })
                ->sum('payments.amount');

            $appointments = Appointment::where('clinic_id', $clinicId)
                ->where('doctor_id', $doctor->id)
                ->whereBetween('start_at', [$from, $to . ' 23:59:59'])
                ->count();

            $productivity[] = [
                'doctor'       => $doctor,
                'treatments'   => $treatments,
                'appointments' => $appointments,
                'revenue'      => $revenue,
            ];
        }

        usort($productivity, fn($a, $b) => $b['revenue'] <=> $a['revenue']);

        return view('reports.doctor_productivity', compact('productivity', 'from', 'to'));
    }

    public function accountStatement(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;
        $patientId = $request->patient_id;
        $patient = null;
        $invoices = collect();
        $balance = 0;

        if ($patientId) {
            $patient = Patient::where('clinic_id', $clinicId)->findOrFail($patientId);
            $invoices = Invoice::where('clinic_id', $clinicId)
                ->where('patient_id', $patientId)
                ->with('payments')
                ->orderBy('issue_date')
                ->get();

            $totalBilled = $invoices->sum('total');
            $totalPaid = $invoices->flatMap->payments->sum('amount');
            $balance = $totalBilled - $totalPaid;
        }

        $patients = Patient::where('clinic_id', $clinicId)->orderBy('last_name')->get();

        return view('reports.account_statement', compact('patients', 'patient', 'invoices', 'balance'));
    }

    public function exportPatients(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;
        $from = $request->from;
        $to = $request->to;

        return Excel::download(
            new PatientsReportExport($clinicId, $from, $to),
            __('reports.export_patients_report') . '_' . now()->format('Ymd') . '.xlsx'
        );
    }

    public function doctorProductivityPdf(Request $request)
    {
        $clinicId = auth()->user()->clinic_id;
        $from = $request->from ?: now()->startOfMonth()->toDateString();
        $to = $request->to ?: now()->toDateString();

        $doctors = User::role('doctor')->where('clinic_id', $clinicId)->get();

        $productivity = [];
        foreach ($doctors as $doctor) {
            $treatments = Treatment::where('clinic_id', $clinicId)
                ->where('doctor_id', $doctor->id)
                ->whereBetween('performed_at', [$from, $to])
                ->count();

            $revenue = Payment::where('payments.clinic_id', $clinicId)
                ->whereBetween('payment_date', [$from, $to])
                ->join('invoices', 'payments.invoice_id', '=', 'invoices.id')
                ->join('patients', 'invoices.patient_id', '=', 'patients.id')
                ->join('treatments', function ($j) use ($doctor) {
                    $j->on('treatments.patient_id', '=', 'patients.id')
                      ->where('treatments.doctor_id', '=', $doctor->id);
                })
                ->sum('payments.amount');

            $appointments = Appointment::where('clinic_id', $clinicId)
                ->where('doctor_id', $doctor->id)
                ->whereBetween('start_at', [$from, $to . ' 23:59:59'])
                ->count();

            $productivity[] = [
                'doctor'       => $doctor,
                'treatments'   => $treatments,
                'appointments' => $appointments,
                'revenue'      => $revenue,
            ];
        }

        usort($productivity, fn($a, $b) => $b['revenue'] <=> $a['revenue']);

        $pdf = Pdf::loadView('reports.doctor_productivity_pdf', compact('productivity', 'from', 'to'));
        return $pdf->download(__('reports.doctor_productivity') . '_' . now()->format('Ymd') . '.pdf');
    }

    public function agingPdf()
    {
        $clinicId = auth()->user()->clinic_id;
        $now = now();

        $invoices = Invoice::with('patient', 'payments')
            ->where('clinic_id', $clinicId)
            ->whereIn('status', ['sent', 'partial', 'overdue'])
            ->where('due_date', '<', $now)
            ->orderBy('due_date')
            ->get()
            ->map(function ($inv) use ($now) {
                $paid = $inv->payments->sum('amount');
                $balance = $inv->total - $paid;
                $daysOverdue = $inv->due_date->diffInDays($now, false);
                $inv->balance = $balance;
                $inv->days_overdue = $daysOverdue > 0 ? $daysOverdue : 0;
                return $inv;
            })
            ->filter(fn($inv) => $inv->balance > 0);

        $buckets = [
            '0_30'  => collect(), '31_60' => collect(),
            '61_90' => collect(), '90_plus' => collect(),
        ];

        foreach ($invoices as $inv) {
            switch (true) {
                case $inv->days_overdue <= 30:  $buckets['0_30']->push($inv); break;
                case $inv->days_overdue <= 60:  $buckets['31_60']->push($inv); break;
                case $inv->days_overdue <= 90:  $buckets['61_90']->push($inv); break;
                default: $buckets['90_plus']->push($inv); break;
            }
        }

        $totals = [];
        foreach ($buckets as $key => $items) {
            $totals[$key] = [
                'count'   => $items->count(),
                'balance' => $items->sum('balance'),
            ];
        }
        $totals['all'] = [
            'count'   => $invoices->count(),
            'balance' => $invoices->sum('balance'),
        ];

        $pdf = Pdf::loadView('reports.aging_pdf', compact('buckets', 'totals'));
        return $pdf->download(__('reports.aging_title') . '_' . now()->format('Ymd') . '.pdf');
    }

    public function inventoryValuation()
    {
        $clinicId = auth()->user()->clinic_id;

        $items = InventoryItem::where('clinic_id', $clinicId)
            ->orderBy('name')
            ->get()
            ->map(function ($item) {
                $item->total_value = $item->stock * $item->unit_cost;
                return $item;
            });

        $totalValue = $items->sum('total_value');
        $totalStock = $items->sum('stock');
        $itemCount = $items->count();
        $lowStockCount = $items->filter->isLowStock()->count();

        $byCategory = $items->groupBy('category')->map(function ($group, $category) {
            return [
                'category'    => $category ?: __('inventory.uncategorized'),
                'count'       => $group->count(),
                'total_value' => $group->sum('total_value'),
            ];
        })->sortByDesc('total_value');

        return view('reports.inventory_valuation', compact(
            'items', 'totalValue', 'totalStock', 'itemCount', 'lowStockCount', 'byCategory'
        ));
    }

    public function inventoryValuationPdf()
    {
        $clinicId = auth()->user()->clinic_id;

        $items = InventoryItem::where('clinic_id', $clinicId)
            ->orderBy('name')
            ->get()
            ->map(function ($item) {
                $item->total_value = $item->stock * $item->unit_cost;
                return $item;
            });

        $totalValue = $items->sum('total_value');
        $totalStock = $items->sum('stock');
        $itemCount = $items->count();
        $lowStockCount = $items->filter->isLowStock()->count();

        $byCategory = $items->groupBy('category')->map(function ($group, $category) {
            return [
                'category'    => $category ?: __('inventory.uncategorized'),
                'count'       => $group->count(),
                'total_value' => $group->sum('total_value'),
            ];
        })->sortByDesc('total_value');

        $pdf = Pdf::loadView('reports.inventory_valuation_pdf', compact(
            'items', 'totalValue', 'totalStock', 'itemCount', 'lowStockCount', 'byCategory'
        ));
        return $pdf->download(__('reports.inventory_valuation') . '_' . now()->format('Ymd') . '.pdf');
    }
}
