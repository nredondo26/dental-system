@extends('layouts.app')

@section('title', 'Estado de cuenta')
@section('page-title', 'Estado de cuenta por paciente')

@section('content')
<form class="row g-2 mb-4 align-items-end">
    <div class="col-auto">
        <label class="form-label small text-muted mb-1">{{ __('patients.patient') }}</label>
        <select name="patient_id" class="form-select form-select-sm" style="min-width:250px" onchange="this.form.submit()">
            <option value="">{{ __('app.select') }}</option>
            @foreach($patients as $p)
                <option value="{{ $p->id }}" @selected($patient && $patient->id === $p->id)>{{ $p->full_name }} ({{ $p->code }})</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <a href="{{ route('reports.account-statement', ['patient_id' => $patient?->id]) }}" class="btn btn-success btn-sm">
            <i class="bi bi-file-pdf me-1"></i>{{ __('app.pdf') }}
        </a>
    </div>
</form>

@if($patient)
<div class="card mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h5 class="fw-bold mb-1">{{ $patient->full_name }}</h5>
                <div class="text-muted small">{{ $patient->code }} &bull; {{ $patient->email ?? '—' }} &bull; {{ $patient->phone ?? '—' }}</div>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="text-muted small">{{ __('reports.total_billed') }}</div>
                <div class="fs-4 fw-bold">{{ currency_format($invoices->sum('total')) }}</div>
                <div class="text-muted small mt-1">{{ __('reports.total_paid') }}</div>
                <div class="fs-4 fw-bold text-success">{{ currency_format($invoices->flatMap->payments->sum('amount')) }}</div>
                <div class="text-muted small mt-1">{{ __('reports.balance') }}</div>
                <div class="fs-4 fw-bold {{ $balance > 0 ? 'text-danger' : ($balance < 0 ? 'text-success' : '') }}">{{ currency_format(abs($balance)) }} {{ $balance > 0 ? __('reports.debit') : ($balance < 0 ? __('reports.credit') : '') }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <th>{{ __('reports.date') }}</th>
                    <th>{{ __('invoices.invoice') }}</th>
                    <th>{{ __('app.status') }}</th>
                    <th class="text-end">{{ __('invoices.total') }}</th>
                    <th class="text-end">{{ __('reports.paid') }}</th>
                    <th class="text-end">{{ __('reports.balance') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                <tr>
                    <td>{{ $invoice->issue_date->format('d/m/Y') }}</td>
                    <td><a href="{{ route('invoices.show', $invoice) }}">{{ $invoice->invoice_number }}</a></td>
                    <td><span class="badge bg-{{ $invoice->status === 'paid' ? 'success' : ($invoice->status === 'partial' ? 'warning' : ($invoice->status === 'overdue' ? 'danger' : 'secondary')) }}">{{ __('invoices.status_' . $invoice->status) }}</span></td>
                    <td class="text-end">{{ currency_format($invoice->total) }}</td>
                    <td class="text-end">{{ currency_format($invoice->payments->sum('amount')) }}</td>
                    <td class="text-end fw-semibold {{ ($invoice->total - $invoice->payments->sum('amount')) > 0 ? 'text-danger' : 'text-success' }}">{{ currency_format(abs($invoice->total - $invoice->payments->sum('amount'))) }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">{{ __('reports.no_invoices') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@else
<div class="card">
    <div class="card-body text-center py-5 text-muted">
        <i class="bi bi-search fs-1 d-block mb-2"></i>
        {{ __('reports.select_patient') }}
    </div>
</div>
@endif
@endsection
