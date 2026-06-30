@extends('layouts.app')

@section('title', __('patients.edit'))
@section('page-title', __('patients.edit') . ' — ' . $patient->full_name)

@section('page-actions')
    <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>{{ __('app.back') }}
    </a>
@endsection

@section('content')
<div class="card" style="max-width:720px">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('patients.update', $patient) }}">
            @csrf @method('PUT')
            @include('patients._form', ['patient' => $patient])
            {{-- Campos extra en edición --}}
            <div class="row g-3 mt-1">
                <div class="col-md-6">
                    <label class="form-label">{{ __('patients.occupation') }}</label>
                    <input type="text" name="occupation" class="form-control" value="{{ old('occupation', $patient->occupation) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('patients.insurance') }}</label>
                    <input type="text" name="insurance_company" class="form-control" value="{{ old('insurance_company', $patient->insurance_company) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('patients.insurance_number') }}</label>
                    <input type="text" name="insurance_number" class="form-control" value="{{ old('insurance_number', $patient->insurance_number) }}">
                </div>
                <div class="col-12">
                    <label class="form-label">{{ __('patients.notes') }}</label>
                    <textarea name="notes" class="form-control" rows="3">{{ old('notes', $patient->notes) }}</textarea>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary px-4"><i class="bi bi-check-lg me-1"></i>{{ __('app.save') }}</button>
                <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary">{{ __('app.cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection
