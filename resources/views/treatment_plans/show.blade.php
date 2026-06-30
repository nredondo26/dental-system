@extends('layouts.app')

@section('title', $treatmentPlan->title)
@section('page-title', $treatmentPlan->title)

@section('page-actions')
    @can('treatments.edit')
    <a href="{{ route('patients.treatment_plans.edit', [$patient, $treatmentPlan]) }}" class="btn btn-outline-secondary btn-sm me-2">
        <i class="bi bi-pencil me-1"></i>{{ __('app.edit') }}
    </a>
    @endcan
    <a href="{{ route('patients.treatment_plans.pdf', [$patient, $treatmentPlan]) }}" class="btn btn-success btn-sm me-2">
        <i class="bi bi-file-pdf me-1"></i>{{ __('app.pdf') }}
    </a>
    <a href="{{ route('patients.treatment_plans.index', $patient) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>{{ __('app.back') }}
    </a>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h5 class="fw-bold">{{ $treatmentPlan->title }}</h5>
                        <p class="text-muted mb-0">{{ $treatmentPlan->description }}</p>
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                        @php $c = match($treatmentPlan->status) { 'active' => 'success', 'completed' => 'primary', 'cancelled' => 'danger', default => 'secondary' }; @endphp
                        <span class="badge bg-{{ $c }} fs-6">{{ __('treatment_plans.status.' . $treatmentPlan->status) }}</span>
                        @if($treatmentPlan->status === 'draft')
                        <form method="POST" action="{{ route('patients.treatment_plans.accept', [$patient, $treatmentPlan]) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-success"><i class="bi bi-check-lg"></i> {{ __('treatment_plans.accept') }}</button>
                        </form>
                        <form method="POST" action="{{ route('patients.treatment_plans.reject', [$patient, $treatmentPlan]) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('{{ __('app.confirm_delete') }}')"><i class="bi bi-x-lg"></i> {{ __('treatment_plans.reject') }}</button>
                        </form>
                        @endif
                        @if(in_array($treatmentPlan->status, ['active', 'completed']))
                        <form method="POST" action="{{ route('patients.treatment_plans.convert-invoice', [$patient, $treatmentPlan]) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-primary"><i class="bi bi-receipt"></i> {{ __('treatment_plans.convert_to_invoice') }}</button>
                        </form>
                        @endif
                    </div>
                </div>
                <div class="row text-muted small">
                    <div class="col-md-4"><strong>{{ __('appointments.doctor') }}:</strong> {{ $treatmentPlan->doctor->name }}</div>
                    <div class="col-md-4"><strong>{{ __('treatment_plans.start_date') }}:</strong> {{ $treatmentPlan->start_date?->format('d/m/Y') ?? '—' }}</div>
                    <div class="col-md-4"><strong>{{ __('treatment_plans.end_date') }}:</strong> {{ $treatmentPlan->end_date?->format('d/m/Y') ?? '—' }}</div>
                </div>
            </div>
        </div>

        {{-- Tratamientos asociados --}}
        <div class="card">
            <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0"><i class="bi bi-bandaid me-2"></i>{{ __('treatment_plans.treatments') }}</h6>
                @can('treatments.create')
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addTreatmentModal">
                    <i class="bi bi-plus-lg me-1"></i>{{ __('treatment_plans.add_treatment') }}
                </button>
                @endcan
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                        <tr>
                            <th>{{ __('treatment_plans.name') }}</th>
                            <th>{{ __('treatment_plans.tooth') }}</th>
                            <th class="text-end">{{ __('treatment_plans.price') }}</th>
                            <th class="text-end">{{ __('treatment_plans.discount') }}</th>
                            <th class="text-end">{{ __('treatment_plans.total') }}</th>
                            <th>{{ __('app.status') }}</th>
                            @can('treatments.delete')<th></th>@endcan
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($treatmentPlan->treatments as $t)
                        <tr>
                            <td>{{ $t->name }}</td>
                            <td>{{ $t->tooth_number ?? '—' }}</td>
                            <td class="text-end">{{ currency_format($t->price) }}</td>
                            <td class="text-end">{{ currency_format($t->discount) }}</td>
                            <td class="text-end fw-semibold">{{ currency_format($t->total) }}</td>
                            <td><span class="badge bg-{{ $t->status === 'completed' ? 'success' : 'warning' }}">{{ $t->status }}</span></td>
                            @can('treatments.delete')
                            <td class="text-end">
                                <form method="POST" action="{{ route('patients.treatment_plans.treatments.destroy', [$patient, $treatmentPlan, $t]) }}" class="d-inline"
                                      onsubmit="return confirm('{{ __('app.confirm_delete') }}')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                            @endcan
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">{{ __('treatment_plans.no_treatments') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <div class="text-muted small">{{ __('treatment_plans.total') }}</div>
                <div class="fs-2 fw-bold">{{ currency_format($treatmentPlan->total) }}</div>
            </div>
        </div>
    </div>
</div>

@can('treatments.create')
{{-- Modal: Agregar tratamiento --}}
<div class="modal fade" id="addTreatmentModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('patients.treatment_plans.treatments.store', [$patient, $treatmentPlan]) }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">{{ __('treatment_plans.add_treatment') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">{{ __('treatment_plans.service') }}</label>
                    <select name="service_id" class="form-select">
                        <option value="">{{ __('app.select') }}</option>
                        @foreach(\App\Models\Service::where('clinic_id', auth()->user()->clinic_id)->get() as $service)
                            <option value="{{ $service->id }}">{{ $service->name }} — {{ currency_format($service->price) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">{{ __('treatment_plans.name') }} *</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('treatment_plans.tooth') }}</label>
                    <input type="text" name="tooth_number" class="form-control" placeholder="11, 12, ...">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('treatment_plans.surface') }}</label>
                    <input type="text" name="surface" class="form-control" placeholder="M, O, D...">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">{{ __('app.status') }}</label>
                    <select name="status" class="form-select">
                        <option value="pending">{{ __('treatment_plans.status_pending') }}</option>
                        <option value="in_progress">{{ __('treatment_plans.status_in_progress') }}</option>
                        <option value="completed">{{ __('treatment_plans.status_completed') }}</option>
                        <option value="cancelled">{{ __('treatment_plans.status_cancelled') }}</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">{{ __('treatment_plans.price') }} *</label>
                    <div class="input-group">
                        <span class="input-group-text">{{ currency_symbol() }}</span>
                        <input type="number" name="price" class="form-control" min="0" step="0.01" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('treatment_plans.discount') }}</label>
                    <div class="input-group">
                        <span class="input-group-text">{{ currency_symbol() }}</span>
                        <input type="number" name="discount" class="form-control" min="0" step="0.01" value="0">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">{{ __('app.notes') }}</label>
                    <textarea name="notes" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ __('app.cancel') }}</button>
                <button type="submit" class="btn btn-primary">{{ __('app.save') }}</button>
            </div>
        </form>
    </div>
</div>
@endcan
@endsection
