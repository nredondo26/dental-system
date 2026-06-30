<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $clinicId = auth()->user()->clinic_id;
        $today = now()->toDateString();

        $stats = [
            'patients_total'    => Patient::where('clinic_id', $clinicId)->count(),
            'patients_month'    => Patient::where('clinic_id', $clinicId)->whereMonth('created_at', now()->month)->count(),
            'appointments_today'=> Appointment::where('clinic_id', $clinicId)->whereDate('start_at', $today)->count(),
            'appointments_pending' => Appointment::where('clinic_id', $clinicId)->whereDate('start_at', $today)->where('status', 'scheduled')->count(),
            'revenue_month'     => Payment::where('clinic_id', $clinicId)->whereMonth('payment_date', now()->month)->sum('amount'),
            'invoices_pending'  => Invoice::where('clinic_id', $clinicId)->whereIn('status', ['draft', 'sent', 'partial'])->count(),
        ];

        $todayAppointments = Appointment::with(['patient', 'doctor'])
            ->where('clinic_id', $clinicId)
            ->whereDate('start_at', $today)
            ->orderBy('start_at')
            ->get();

        $recentPatients = Patient::where('clinic_id', $clinicId)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact('stats', 'todayAppointments', 'recentPatients'));
    }
}
