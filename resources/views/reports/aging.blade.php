@extends('layouts.app')

@section('title', __('reports.aging_title'))
@section('page-title', __('reports.aging_title'))

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card p-3" style="border-color: #198754">
            <div class="text-muted small">{{ __('reports.aging_0_30') }}</div>
            <div class="fs-3 fw-bold">{{ currency_format($totals['0_30']['balance']) }}</div>
            <div class="text-muted" style="font-size:.75rem;">{{ $totals['0_30']['count'] }} {{ __('invoices.title') }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card p-3" style="border-color: #ffc107">
            <div class="text-muted small">{{ __('reports.aging_31_60') }}</div>
            <div class="fs-3 fw-bold">{{ currency_format($totals['31_60']['balance']) }}</div>
            <div class="text-muted" style="font-size:.75rem;">{{ $totals['31_60']['count'] }} {{ __('invoices.title') }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card p-3" style="border-color: #fd7e14">
            <div class="text-muted small">{{ __('reports.aging_61_90') }}</div>
            <div class="fs-3 fw-bold">{{ currency_format($totals['61_90']['balance']) }}</div>
            <div class="text-muted" style="font-size:.75rem;">{{ $totals['61_90']['count'] }} {{ __('invoices.title') }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card stat-card p-3" style="border-color: #dc3545">
            <div class="text-muted small">{{ __('reports.aging_90_plus') }}</div>
            <div class="fs-3 fw-bold">{{ currency_format($totals['90_plus']['balance']) }}</div>
            <div class="text-muted" style="font-size:.75rem;">{{ $totals['90_plus']['count'] }} {{ __('invoices.title') }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-sm mb-0">
            <thead class="table-light">
                <tr>
                    <th>{{ __('reports.bucket') }}</th>
                    <th>{{ __('patients.patient') }}</th>
                    <th>{{ __('invoices.invoice') }}</th>
                    <th>{{ __('invoices.issue_date') }}</th>
                    <th>{{ __('invoices.due_date') }}</th>
                    <th class="text-end">{{ __('invoices.total') }}</th>
                    <th class="text-end">{{ __('reports.balance') }}</th>
                    <th class="text-end">{{ __('reports.days_overdue') }}</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $bucketLabels = ['0_30' => __('reports.aging_0_30'), '31_60' => __('reports.aging_31_60'), '61_90' => __('reports.aging_61_90'), '90_plus' => __('reports.aging_90_plus')];
                    $bucketColors = ['0_30' => 'success', '31_60' => 'warning', '61_90' => 'orange', '90_plus' => 'danger'];
                @endphp
                @foreach(['0_30', '31_60', '61_90', '90_plus'] as $bucket)
                    @forelse($buckets[$bucket] as $inv)
                    <tr>
                        <td><span class="badge bg-{{ $bucketColors[$bucket] }}">{{ $bucketLabels[$bucket] }}</span></td>
                        <td><a href="{{ route('patients.show', $inv->patient) }}">{{ $inv->patient->full_name }}</a></td>
                        <td><a href="{{ route('invoices.show', $inv) }}">{{ $inv->invoice_number }}</a></td>
                        <td>{{ $inv->issue_date->format('d/m/Y') }}</td>
                        <td>{{ $inv->due_date->format('d/m/Y') }}</td>
                        <td class="text-end">{{ currency_format($inv->total) }}</td>
                        <td class="text-end fw-semibold text-danger">{{ currency_format($inv->balance) }}</td>
                        <td class="text-end">{{ $inv->days_overdue }} {{ __('reports.days') }}</td>
                    </tr>
                    @empty
                        @if($loop->first)
                        <tr><td colspan="8" class="text-center py-4 text-muted">{{ __('reports.no_overdue') }}</td></tr>
                        @endif
                    @endforelse
                @endforeach
            </tbody>
            <tfoot class="table-light fw-semibold">
                <tr>
                    <td colspan="6" class="text-end">{{ __('reports.total') }}:</td>
                    <td class="text-end text-danger">{{ currency_format($totals['all']['balance']) }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
