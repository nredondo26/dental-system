@extends('layouts.app')

@section('title', $patient->full_name)
@section('page-title', $patient->full_name)

@section('page-actions')
    @can('patients.edit')
    <a href="{{ route('patients.edit', $patient) }}" class="btn btn-outline-secondary me-2">
        <i class="bi bi-pencil me-1"></i>{{ __('app.edit') }}
    </a>
    @endcan
    @can('appointments.create')
    <a href="{{ route('appointments.create', ['patient_id' => $patient->id]) }}" class="btn btn-primary">
        <i class="bi bi-calendar-plus me-1"></i>{{ __('appointments.new') }}
    </a>
    @endcan
@endsection

@section('content')
<div class="row g-3">
    {{-- Datos personales --}}
    <div class="col-lg-4">
        <div class="card text-center p-4 mb-3">
            <img src="https://ui-avatars.com/api/?name={{ urlencode($patient->full_name) }}&size=96&background=0d6efd&color=fff"
                 class="rounded-circle mx-auto mb-3" width="96" height="96">
            <h5 class="fw-bold mb-0">{{ $patient->full_name }}</h5>
            <div class="text-muted small mb-2">{{ $patient->code }}</div>
            @if($patient->age)
                <span class="badge bg-primary">{{ $patient->age }} {{ __('patients.years') }}</span>
            @endif
        </div>
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold border-bottom pb-2 mb-3">{{ __('patients.contact_info') }}</h6>
                <dl class="row mb-0">
                    <dt class="col-5 text-muted small">{{ __('patients.phone') }}</dt>
                    <dd class="col-7 small">{{ $patient->phone ?? '—' }}</dd>
                    <dt class="col-5 text-muted small">{{ __('patients.email') }}</dt>
                    <dd class="col-7 small">{{ $patient->email ?? '—' }}</dd>
                    <dt class="col-5 text-muted small">{{ __('patients.blood_type') }}</dt>
                    <dd class="col-7 small"><span class="badge bg-danger">{{ $patient->blood_type ?? '—' }}</span></dd>
                    <dt class="col-5 text-muted small">{{ __('patients.insurance') }}</dt>
                    <dd class="col-7 small">{{ $patient->insurance_company ?? '—' }}</dd>
                    @if($patient->document_type && $patient->document_number)
                    <dt class="col-5 text-muted small">{{ __('patients.document_type') }}</dt>
                    <dd class="col-7 small">{{ $patient->document_type }} {{ $patient->document_number }}{{ $patient->dv ? '-' . $patient->dv : '' }}</dd>
                    @endif
                    @if($patient->regime)
                    <dt class="col-5 text-muted small">{{ __('patients.regime') }}</dt>
                    <dd class="col-7 small">{{ __("patients.{$patient->regime}") }}</dd>
                    @endif
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        {{-- Tabs --}}
        <ul class="nav nav-tabs mb-3" id="patientTabs">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="tab" href="#tab-appointments">
                    <i class="bi bi-calendar3 me-1"></i>{{ __('nav.appointments') }}
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#tab-treatments">
                    <i class="bi bi-bandaid me-1"></i>{{ __('nav.treatments') }}
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('patients.clinical_record.show', $patient) }}">
                    <i class="bi bi-clipboard2-pulse me-1"></i>{{ __('nav.clinical_record') }}
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="tab" href="#tab-invoices">
                    <i class="bi bi-receipt me-1"></i>{{ __('nav.invoices') }}
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('patients.treatment_plans.index', $patient) }}">
                    <i class="bi bi-clipboard2-pulse me-1"></i>Planes Trat.
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('patients.prescriptions.index', $patient) }}">
                    <i class="bi bi-capsule me-1"></i>Recetas
                </a>
            </li>
        </ul>

        <div class="tab-content">
            {{-- Citas --}}
            <div class="tab-pane fade show active" id="tab-appointments">
                <div class="card">
                    <div class="card-body p-0">
                        @forelse($patient->appointments as $apt)
                        <div class="d-flex align-items-center p-3 border-bottom">
                            <div class="text-center me-3" style="min-width:55px">
                                <div class="fw-bold small">{{ $apt->start_at->format('d/m') }}</div>
                                <div class="text-muted" style="font-size:.7rem">{{ $apt->start_at->format('H:i') }}</div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="small fw-semibold">{{ $apt->title ?? $apt->reason }}</div>
                                <div class="text-muted" style="font-size:.75rem">{{ $apt->doctor->name }}</div>
                            </div>
                            <span class="badge bg-{{ $apt->status === 'completed' ? 'success' : ($apt->status === 'cancelled' ? 'danger' : 'primary') }}">
                                {{ __('appointments.status.' . $apt->status) }}
                            </span>
                        </div>
                        @empty
                        <div class="text-center text-muted py-4">{{ __('patients.no_appointments') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Tratamientos --}}
            <div class="tab-pane fade" id="tab-treatments">
                <div class="card">
                    <div class="card-body p-0">
                        @forelse($patient->treatments as $t)
                        <div class="d-flex align-items-center p-3 border-bottom">
                            <div class="me-3" style="min-width:55px">
                                <div class="fw-bold small">{{ $t->performed_at->format('d/m/Y') }}</div>
                            </div>
                            <div class="flex-grow-1">
                                <div class="small fw-semibold">{{ $t->name }}</div>
                                @if($t->tooth_number)<div class="text-muted" style="font-size:.75rem">{{ __('treatments.tooth') }}: {{ $t->tooth_number }}</div>@endif
                            </div>
                            <div class="text-end">
                                <div class="fw-semibold small">{{ currency_format($t->total) }}</div>
                                <span class="badge bg-{{ $t->status === 'completed' ? 'success' : 'warning' }} text-dark">{{ __('treatments.status.' . $t->status) }}</span>
                            </div>
                        </div>
                        @empty
                        <div class="text-center text-muted py-4">{{ __('patients.no_treatments') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Facturas --}}
            <div class="tab-pane fade" id="tab-invoices">
                <div class="card">
                    <div class="card-body p-0">
                        @forelse($patient->invoices as $inv)
                        <a href="{{ route('invoices.show', $inv) }}" class="d-flex align-items-center p-3 border-bottom text-decoration-none text-dark">
                            <div class="flex-grow-1">
                                <div class="fw-semibold small">{{ $inv->invoice_number }}</div>
                                <div class="text-muted" style="font-size:.75rem">{{ $inv->issue_date->format('d/m/Y') }}</div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold">{{ currency_format($inv->total) }}</div>
                                <span class="badge bg-{{ $inv->status === 'paid' ? 'success' : ($inv->status === 'cancelled' ? 'secondary' : 'warning') }} text-dark">
                                    {{ __('invoices.status.' . $inv->status) }}
                                </span>
                            </div>
                        </a>
                        @empty
                        <div class="text-center text-muted py-4">{{ __('patients.no_invoices') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
