@extends('layouts.app')

@section('title', isset($treatmentPlan) ? __('treatment_plans.edit') : __('treatment_plans.new'))
@section('page-title', (isset($treatmentPlan) ? __('treatment_plans.edit') : __('treatment_plans.new')) . ' — ' . $patient->full_name)

@section('page-actions')
    <a href="{{ route('patients.treatment_plans.index', $patient) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>{{ __('app.back') }}
    </a>
@endsection

@section('content')
<form method="POST" action="{{ isset($treatmentPlan) ? route('patients.treatment_plans.update', [$patient, $treatmentPlan]) : route('patients.treatment_plans.store', $patient) }}">
    @csrf
    @if(isset($treatmentPlan)) @method('PUT') @endif

    <div class="card">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">{{ __('treatment_plans.title_field') }} *</label>
                    <input type="text" name="title" class="form-control" value="{{ old('title', $treatmentPlan->title ?? '') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Doctor *</label>
                    <select name="doctor_id" class="form-select select2" required>
                        <option value="">{{ __('app.select') }}</option>
                        @foreach($doctors as $doc)
                            <option value="{{ $doc->id }}" @selected(old('doctor_id', $treatmentPlan->doctor_id ?? '') == $doc->id)>{{ $doc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('treatment_plans.start_date') }}</label>
                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date', isset($treatmentPlan) && $treatmentPlan->start_date ? $treatmentPlan->start_date->format('Y-m-d') : '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('treatment_plans.end_date') }}</label>
                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date', isset($treatmentPlan) && $treatmentPlan->end_date ? $treatmentPlan->end_date->format('Y-m-d') : '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('treatment_plans.total') }}</label>
                    <input type="number" name="total" class="form-control" min="0" step="0.01" value="{{ old('total', $treatmentPlan->total ?? 0) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">{{ __('app.status') }}</label>
                    <select name="status" class="form-select">
                        @foreach(['draft','active','completed','cancelled'] as $s)
                            <option value="{{ $s }}" @selected(old('status', $treatmentPlan->status ?? 'draft') === $s)>{{ __('treatment_plans.status.' . $s) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">{{ __('treatment_plans.description') }}</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', $treatmentPlan->description ?? '') }}</textarea>
                </div>
            </div>
        </div>
        <div class="card-footer bg-white text-end">
            <a href="{{ route('patients.treatment_plans.index', $patient) }}" class="btn btn-outline-secondary me-2">{{ __('app.cancel') }}</a>
            <button class="btn btn-primary px-4">{{ __('app.save') }}</button>
        </div>
    </div>
</form>
@endsection
