@extends('portal.layout')

@section('title', __('portal.reschedule_title'))
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">{{ __('portal.reschedule_title') }}</h4>
    <a href="{{ route('portal.appointments') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>{{ __('app.details') }}
    </a>
</div>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="fw-bold mb-0">{{ __('portal.current_appointment') }}</h6>
            </div>
            <div class="card-body">
                <table class="table table-sm borderless mb-0">
                    <tr>
                        <th class="ps-0">{{ __('portal.doctor') }}</th>
                        <td>{{ $appointment->doctor->name }}</td>
                    </tr>
                    <tr>
                        <th class="ps-0">{{ __('portal.date') }}</th>
                        <td>{{ $appointment->start_at->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th class="ps-0">{{ __('portal.status') }}</th>
                        <td>@php $c = match($appointment->status) { 'confirmed' => 'info', 'in_progress' => 'warning', default => 'primary' }; @endphp
                            <span class="badge bg-{{ $c }}">{{ __('appointments.status.' . $appointment->status) }}</span>
                        </td>
                    </tr>
                    @if($appointment->reason)
                    <tr>
                        <th class="ps-0">{{ __('portal.reason') }}</th>
                        <td>{{ $appointment->reason }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="fw-bold mb-0">{{ __('portal.reschedule_title') }}</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('portal.appointments.reschedule.update', $appointment) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">{{ __('portal.select_doctor') }}</label>
                        <select name="doctor_id" class="form-select @error('doctor_id') is-invalid @enderror" required>
                            <option value="">{{ __('portal.select_doctor') }}</option>
                            @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}" {{ old('doctor_id', $appointment->doctor_id) == $doctor->id ? 'selected' : '' }}>
                                {{ $doctor->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('doctor_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('portal.select_new_date') }}</label>
                        <input type="date" name="preferred_date" class="form-control @error('preferred_date') is-invalid @enderror"
                               value="{{ old('preferred_date', $appointment->start_at->format('Y-m-d')) }}" required>
                        @error('preferred_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('portal.select_new_time') }}</label>
                        <input type="time" name="preferred_time" class="form-control @error('preferred_time') is-invalid @enderror"
                               value="{{ old('preferred_time', $appointment->start_at->format('H:i')) }}">
                        @error('preferred_time')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('portal.reason') }}</label>
                        <textarea name="reason" class="form-control @error('reason') is-invalid @enderror" rows="3">{{ old('reason', $appointment->reason) }}</textarea>
                        @error('reason')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>{{ __('portal.reschedule') }}
                        </button>
                        <a href="{{ route('portal.appointments') }}" class="btn btn-outline-secondary">{{ __('app.cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
