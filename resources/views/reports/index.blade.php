@extends('layouts.app')

@section('title', __('reports.title'))
@section('page-title', __('reports.title'))

@section('page-actions')
    <a href="{{ route('reports.export-income', ['from' => $from, 'to' => $to]) }}" class="btn btn-success btn-sm me-2">
        <i class="bi bi-file-earmark-excel me-1"></i>{{ __('reports.export_excel') }} Ingresos
    </a>
    <a href="{{ route('reports.export-patients', ['from' => $from, 'to' => $to]) }}" class="btn btn-success btn-sm">
        <i class="bi bi-file-earmark-excel me-1"></i>{{ __('reports.export_excel') }} Pacientes
    </a>
@endsection

@section('content')
{{-- Filtro de período --}}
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

{{-- Tarjetas de totales --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3" style="border-color: #198754">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small">{{ __('reports.total_revenue') }}</div>
                    <div class="fs-3 fw-bold text-success">{{ currency_format($totals['revenue']) }}</div>
                </div>
                <div class="bg-success bg-opacity-10 p-3 rounded-3"><i class="bi bi-cash-stack fs-4 text-success"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3" style="border-color: #0d6efd">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small">{{ __('reports.total_patients') }}</div>
                    <div class="fs-3 fw-bold">{{ $totals['patients'] }}</div>
                </div>
                <div class="bg-primary bg-opacity-10 p-3 rounded-3"><i class="bi bi-people fs-4 text-primary"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3" style="border-color: #fd7e14">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small">{{ __('reports.total_appointments') }}</div>
                    <div class="fs-3 fw-bold">{{ $totals['appointments'] }}</div>
                </div>
                <div class="bg-warning bg-opacity-10 p-3 rounded-3"><i class="bi bi-calendar-check fs-4 text-warning"></i></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3" style="border-color: #6f42c1">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="text-muted small">Facturado</div>
                    <div class="fs-3 fw-bold">{{ currency_format($totals['invoices']) }}</div>
                </div>
                <div class="bg-purple bg-opacity-10 p-3 rounded-3"><i class="bi bi-receipt fs-4 text-purple"></i></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Ingresos por día --}}
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0"><i class="bi bi-graph-up me-2 text-primary"></i>{{ __('reports.revenue_by_month') }}</h6>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="250"></canvas>
            </div>
        </div>
    </div>

    {{-- Citas por estado --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0"><i class="bi bi-pie-chart me-2 text-info"></i>{{ __('reports.appointments_by_status') }}</h6>
            </div>
            <div class="card-body">
                <canvas id="appointmentsChart" height="250"></canvas>
            </div>
        </div>
    </div>

    {{-- Ingresos por doctor --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0"><i class="bi bi-person-badge me-2 text-success"></i>{{ __('reports.revenue_by_doctor') }}</h6>
            </div>
            <div class="card-body">
                @forelse($revenueByDoctor as $doctor => $total)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span>{{ $doctor }}</span>
                    <span class="fw-semibold">{{ currency_format($total) }}</span>
                </div>
                <div class="progress mb-3" style="height:6px">
                    @php $pct = $totals['revenue'] > 0 ? round($total / $totals['revenue'] * 100) : 0; @endphp
                    <div class="progress-bar bg-success" style="width:{{ $pct }}%"></div>
                </div>
                @empty
                <p class="text-muted text-center py-3">Sin datos en el período.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Servicios más realizados --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0"><i class="bi bi-list-check me-2 text-warning"></i>{{ __('reports.top_services') }}</h6>
            </div>
            <div class="card-body">
                @forelse($topServices as $service => $count)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span>{{ $service }}</span>
                    <span class="badge bg-primary rounded-pill">{{ $count }}</span>
                </div>
                <div class="progress mb-3" style="height:6px">
                    @php $max = $topServices->max(); $pct = $max > 0 ? round($count / $max * 100) : 0; @endphp
                    <div class="progress-bar bg-warning" style="width:{{ $pct }}%"></div>
                </div>
                @empty
                <p class="text-muted text-center py-3">Sin datos en el período.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.bg-purple { background-color: #6f42c1; }
.text-purple { color: #6f42c1; }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Gráfico de ingresos
    const revCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revCtx, {
        type: 'bar',
        data: {
            labels: @json($revenueData->keys()->map(fn($d) => \Carbon\Carbon::parse($d)->format('d/m'))),
            datasets: [{
                label: 'Ingresos',
                data: @json($revenueData->values()),
                backgroundColor: 'rgba(25, 135, 84, 0.2)',
                borderColor: 'rgba(25, 135, 84, 1)',
                borderWidth: 2,
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { callback: v => '{{ currency_symbol() }}' + v.toLocaleString() } } }
        }
    });

    // Gráfico de citas por estado
    const aptCtx = document.getElementById('appointmentsChart').getContext('2d');
    const statusColors = {
        scheduled: '#0d6efd', confirmed: '#0dcaf0', in_progress: '#ffc107',
        completed: '#198754', cancelled: '#dc3545', no_show: '#6c757d'
    };
    new Chart(aptCtx, {
        type: 'doughnut',
        data: {
            labels: @json($appointmentsByStatus->keys()->map(fn($s) => __('appointments.status.' . $s))),
            datasets: [{
                data: @json($appointmentsByStatus->values()),
                backgroundColor: @json($appointmentsByStatus->keys()->map(fn($s) => $statusColors[$s] ?? '#adb5bd')),
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } }
        }
    });
});
</script>
@endpush
