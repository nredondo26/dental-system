@extends('layouts.app')

@section('title', __('nav.dashboard'))
@section('page-title', __('dashboard.welcome', ['name' => auth()->user()->name]))

@section('content')
{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small">{{ __('dashboard.total_patients') }}</div>
                    <div class="fs-2 fw-bold">{{ number_format($stats['patients_total']) }}</div>
                    <div class="text-success small"><i class="bi bi-plus"></i>{{ $stats['patients_month'] }} {{ __('dashboard.this_month') }}</div>
                </div>
                <div class="bg-primary bg-opacity-10 p-3 rounded-3"><i class="bi bi-people fs-4 text-primary"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3" style="border-color: #198754">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small">{{ __('dashboard.today_appointments') }}</div>
                    <div class="fs-2 fw-bold">{{ $stats['appointments_today'] }}</div>
                    <div class="text-warning small"><i class="bi bi-clock"></i> {{ $stats['appointments_pending'] }} {{ __('dashboard.pending') }}</div>
                </div>
                <div class="bg-success bg-opacity-10 p-3 rounded-3"><i class="bi bi-calendar-check fs-4 text-success"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3" style="border-color: #fd7e14">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small">{{ __('dashboard.revenue_month') }}</div>
                    <div class="fs-2 fw-bold">{{ currency_format($stats['revenue_month']) }}</div>
                </div>
                <div class="bg-warning bg-opacity-10 p-3 rounded-3"><i class="bi bi-cash-stack fs-4 text-warning"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3" style="border-color: #dc3545">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small">{{ __('dashboard.pending_invoices') }}</div>
                    <div class="fs-2 fw-bold">{{ $stats['invoices_pending'] }}</div>
                </div>
                <div class="bg-danger bg-opacity-10 p-3 rounded-3"><i class="bi bi-receipt fs-4 text-danger"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Citas de hoy --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center bg-white border-0 pt-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-calendar-day me-2 text-primary"></i>{{ __('dashboard.today_schedule') }}</h6>
                <a href="{{ route('appointments.calendar') }}" class="btn btn-sm btn-outline-primary">{{ __('dashboard.view_calendar') }}</a>
            </div>
            <div class="card-body p-0">
                @forelse($todayAppointments as $apt)
                <div class="d-flex align-items-center p-3 border-bottom">
                    <div class="text-center me-3" style="min-width:50px">
                        <div class="small text-muted">{{ $apt->start_at->format('H:i') }}</div>
                        <div class="small text-muted">{{ $apt->end_at->format('H:i') }}</div>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $apt->patient->full_name }}</div>
                        <div class="text-muted small">{{ $apt->title ?? $apt->reason }}</div>
                    </div>
                    <div>
                        <span class="badge bg-{{ $apt->status === 'completed' ? 'success' : ($apt->status === 'cancelled' ? 'danger' : 'primary') }}">
                            {{ __('appointments.status.' . $apt->status) }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="text-center text-muted py-5">
                    <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>
                    {{ __('dashboard.no_appointments_today') }}
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Pacientes recientes --}}
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center bg-white border-0 pt-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-person-plus me-2 text-primary"></i>{{ __('dashboard.recent_patients') }}</h6>
                <a href="{{ route('patients.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus"></i> {{ __('patients.new') }}
                </a>
            </div>
            <div class="card-body p-0">
                @foreach($recentPatients as $patient)
                <a href="{{ route('patients.show', $patient) }}" class="d-flex align-items-center p-3 border-bottom text-decoration-none text-dark hover-bg">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($patient->full_name) }}&size=36&background=0d6efd&color=fff"
                         class="rounded-circle me-3" width="36" height="36">
                    <div class="flex-grow-1">
                        <div class="fw-semibold small">{{ $patient->full_name }}</div>
                        <div class="text-muted" style="font-size:.75rem">{{ $patient->code }} · {{ $patient->phone }}</div>
                    </div>
                    <i class="bi bi-chevron-right text-muted small"></i>
                </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
