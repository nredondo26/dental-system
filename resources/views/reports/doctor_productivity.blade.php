@extends('layouts.app')

@section('title', __('reports.doctor_productivity'))
@section('page-title', __('reports.doctor_productivity'))

@section('page-actions')
    <a href="{{ route('reports.doctor-productivity-pdf', ['from' => $from, 'to' => $to]) }}" class="btn btn-success btn-sm">
        <i class="bi bi-file-pdf me-1"></i>{{ __('app.pdf') }}
    </a>
@endsection

@section('content')
<form class="row g-2 mb-4 align-items-end">
    <div class="col-auto">
        <label class="form-label small text-muted mb-1">{{ __('reports.from') }}</label>
        <input type="date" name="from" class="form-control form-control-sm" value="{{ $from }}">
    </div>
    <div class="col-auto">
        <label class="form-label small text-muted mb-1">{{ __('reports.to') }}</label>
        <input type="date" name="to" class="form-control form-control-sm" value="{{ $to }}">
    </div>
    <div class="col-auto">
        <button class="btn btn-primary btn-sm"><i class="bi bi-filter me-1"></i>{{ __('reports.filter') }}</button>
    </div>
</form>

<div class="row g-3">
    @forelse($productivity as $p)
    <div class="col-md-6 col-xl-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="avatar" style="width:44px;height:44px;border-radius:10px;background:var(--primary);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:1rem;flex-shrink:0;">
                        {{ strtoupper(substr($p['doctor']->name, 0, 2)) }}
                    </div>
                    <div>
                        <h6 class="fw-bold mb-0">{{ $p['doctor']->name }}</h6>
                        <div class="text-muted small">{{ $p['doctor']->email }}</div>
                    </div>
                </div>
                <div class="row g-2 text-center">
                    <div class="col-4 border-end">
                        <div class="fs-5 fw-bold">{{ $p['appointments'] }}</div>
                        <div class="text-muted" style="font-size:.7rem;">{{ __('reports.appointments') }}</div>
                    </div>
                    <div class="col-4 border-end">
                        <div class="fs-5 fw-bold">{{ $p['treatments'] }}</div>
                        <div class="text-muted" style="font-size:.7rem;">{{ __('reports.treatments') }}</div>
                    </div>
                    <div class="col-4">
                        <div class="fs-5 fw-bold text-success">{{ currency_format($p['revenue']) }}</div>
                        <div class="text-muted" style="font-size:.7rem;">{{ __('reports.revenue') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card"><div class="card-body text-center py-5 text-muted">{{ __('reports.no_data') }}</div></div>
    </div>
    @endforelse
</div>
@endsection
