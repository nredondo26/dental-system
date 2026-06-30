@extends('layouts.app')

@section('title', __('invoices.title'))
@section('page-title', __('invoices.title'))

@section('page-actions')
    @can('invoices.create')
    <a href="{{ route('invoices.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>{{ __('invoices.new') }}
    </a>
    @endcan
@endsection

@section('content')
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-3">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="{{ __('invoices.number') }}" value="{{ request('search') }}">
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select form-select-sm">
            <option value="">Todos los estados</option>
            @foreach(['draft','sent','partial','paid','cancelled','overdue'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ __('invoices.status.' . $s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-sm btn-outline-secondary">{{ __('appointments.filter') }}</button>
        <a href="{{ route('invoices.index') }}" class="btn btn-sm text-muted ms-1">✕</a>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('invoices.number') }}</th>
                    <th>{{ __('invoices.patient') }}</th>
                    <th>{{ __('invoices.issue_date') }}</th>
                    <th class="text-end">{{ __('invoices.total') }}</th>
                    <th class="text-end">{{ __('invoices.paid') }}</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                <tr>
                    <td class="fw-semibold">{{ $inv->invoice_number }}</td>
                    <td>
                        <a href="{{ route('patients.show', $inv->patient) }}" class="text-decoration-none">
                            {{ $inv->patient->full_name }}
                        </a>
                    </td>
                    <td>{{ $inv->issue_date->format('d/m/Y') }}</td>
                    <td class="text-end">{{ currency_format($inv->total) }}</td>
                    <td class="text-end">{{ currency_format($inv->paid_amount ?? 0) }}</td>
                    <td>
                        @php $color = match($inv->status) { 'paid'=>'success','partial'=>'warning','cancelled'=>'secondary','overdue'=>'danger',default=>'primary' }; @endphp
                        <span class="badge bg-{{ $color }}">{{ __('invoices.status.' . $inv->status) }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('invoices.show', $inv) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-receipt fs-1 d-block mb-2"></i>
                        No hay facturas.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($invoices->hasPages())
    <div class="card-footer bg-white">{{ $invoices->links() }}</div>
    @endif
</div>
@endsection
