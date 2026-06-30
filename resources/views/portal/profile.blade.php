@extends('portal.layout')

@section('title', __('portal.my_data'))
@section('content')

<h4 class="fw-bold mb-4">{{ __('portal.my_data') }}</h4>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card text-center p-4">
            <img src="https://ui-avatars.com/api/?name={{ urlencode($patient->full_name) }}&size=96&background=0d6efd&color=fff"
                 class="rounded-circle mx-auto mb-3" width="96" height="96">
            <h5 class="fw-bold">{{ $patient->full_name }}</h5>
            <div class="text-muted">{{ __('portal.mrn') }}: {{ $patient->code ?? '—' }}</div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white border-0 pt-3">
                <h6 class="fw-bold mb-0">{{ __('portal.personal_info') }}</h6>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted">{{ __('patients.email') }}</dt>
                    <dd class="col-sm-8">{{ $patient->email ?? '—' }}</dd>
                    <dt class="col-sm-4 text-muted">{{ __('patients.phone') }}</dt>
                    <dd class="col-sm-8">{{ $patient->phone ?? '—' }}</dd>
                    <dt class="col-sm-4 text-muted">{{ __('patients.birth_date') }}</dt>
                    <dd class="col-sm-8">{{ $patient->birth_date?->format('d/m/Y') ?? '—' }}
                        @if($patient->age) ({{ $patient->age }} {{ __('portal.age') }}) @endif
                    </dd>
                    <dt class="col-sm-4 text-muted">{{ __('patients.gender') }}</dt>
                    <dd class="col-sm-8">{{ $patient->gender ? __('patients.gender_' . $patient->gender) : '—' }}</dd>
                    <dt class="col-sm-4 text-muted">{{ __('patients.blood_type') }}</dt>
                    <dd class="col-sm-8"><span class="badge bg-danger">{{ $patient->blood_type ?? '—' }}</span></dd>
                    <dt class="col-sm-4 text-muted">{{ __('patients.address') }}</dt>
                    <dd class="col-sm-8">{{ $patient->address ?? '—' }}</dd>
                    <dt class="col-sm-4 text-muted">{{ __('patients.insurance') }}</dt>
                    <dd class="col-sm-8">{{ $patient->insurance_company ?? '—' }}
                        @if($patient->insurance_number) ({{ $patient->insurance_number }}) @endif
                    </dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
