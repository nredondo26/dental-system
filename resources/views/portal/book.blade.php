@extends('portal.layout')

@section('title', __('portal.book_appointment'))
@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white border-0 pt-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-plus-circle me-2 text-primary"></i>{{ __('portal.book_appointment') }}</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('portal.book.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-semibold">{{ __('portal.select_doctor') }} *</label>
                        <select name="doctor_id" class="form-select" required>
                            <option value="">{{ __('app.select') }}</option>
                            @foreach($doctors as $doc)
                                <option value="{{ $doc->id }}" @selected(old('doctor_id') == $doc->id)>{{ $doc->name }}</option>
                            @endforeach
                        </select>
                        @error('doctor_id') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('portal.select_date') }} *</label>
                            <input type="date" name="preferred_date" class="form-control"
                                   value="{{ old('preferred_date') }}" min="{{ date('Y-m-d') }}" required>
                            @error('preferred_date') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('portal.preferred_time') }}</label>
                            <input type="time" name="preferred_time" class="form-control" value="{{ old('preferred_time', '09:00') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('portal.reason') }}</label>
                        <textarea name="reason" class="form-control" rows="3" placeholder="Describe el motivo de tu visita...">{{ old('reason') }}</textarea>
                        @error('reason') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('portal.dashboard') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i>{{ __('app.back') }}
                        </a>
                        <button class="btn btn-primary px-4">
                            <i class="bi bi-send me-1"></i>{{ __('portal.book_appointment') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
