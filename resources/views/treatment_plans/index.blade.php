@extends('layouts.app')

@section('title', __('treatment_plans.title'))
@section('page-title', __('treatment_plans.title') . ' — ' . $patient->full_name)

@section('page-actions')
    @can('treatments.create')
    <a href="{{ route('patients.treatment_plans.create', $patient) }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>{{ __('treatment_plans.new') }}
    </a>
    @endcan
    <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary btn-sm ms-1">
        <i class="bi bi-arrow-left me-1"></i>{{ __('app.back') }}
    </a>
@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('treatment_plans.title_field') }}</th>
                    <th>Doctor</th>
                    <th>{{ __('treatment_plans.start_date') }}</th>
                    <th>{{ __('treatment_plans.end_date') }}</th>
                    <th class="text-end">{{ __('treatment_plans.total') }}</th>
                    <th>{{ __('app.status') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($plans as $plan)
                <tr>
                    <td class="fw-semibold">{{ $plan->title }}</td>
                    <td>{{ $plan->doctor->name }}</td>
                    <td>{{ $plan->start_date?->format('d/m/Y') ?? '—' }}</td>
                    <td>{{ $plan->end_date?->format('d/m/Y') ?? '—' }}</td>
                    <td class="text-end">{{ currency_format($plan->total) }}</td>
                    <td>
                        @php $c = match($plan->status) { 'active' => 'success', 'completed' => 'primary', 'cancelled' => 'danger', default => 'secondary' }; @endphp
                        <span class="badge bg-{{ $c }}">{{ __('treatment_plans.status.' . $plan->status) }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('patients.treatment_plans.show', [$patient, $plan]) }}" class="btn btn-sm btn-outline-primary me-1">
                            <i class="bi bi-eye"></i>
                        </a>
                        @can('treatments.edit')
                        <a href="{{ route('patients.treatment_plans.edit', [$patient, $plan]) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @endcan
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <i class="bi bi-clipboard2-pulse fs-1 d-block mb-2"></i>
                        {{ __('treatment_plans.no_results') }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($plans->hasPages())
    <div class="card-footer bg-white">{{ $plans->links() }}</div>
    @endif
</div>
@endsection
