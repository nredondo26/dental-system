{{-- Modal: Nueva Cita --}}
<div class="modal fade" id="modalNewAppointment" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="{{ route('appointments.store') }}" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-calendar-plus me-2"></i>{{ __('appointments.new') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">{{ __('appointments.patient') }} <span class="text-danger">*</span></label>
                    <select name="patient_id" class="form-select select2" required>
                        <option value="">{{ __('app.select') }}</option>
                        @if(isset($patients))
                            @foreach($patients as $pat)
                                <option value="{{ $pat->id }}">{{ $pat->full_name }} ({{ $pat->code }})</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">{{ __('appointments.doctor') }} <span class="text-danger">*</span></label>
                    <select name="doctor_id" class="form-select" required>
                        <option value="">{{ __('app.select') }}</option>
                        @if(isset($doctors))
                            @foreach($doctors as $doc)
                                <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">{{ __('appointments.start') }} <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="start_at" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">{{ __('appointments.end') }} <span class="text-danger">*</span></label>
                    <input type="datetime-local" name="end_at" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">{{ __('appointments.reason') }}</label>
                    <input type="text" name="reason" class="form-control" maxlength="200">
                </div>
                <div class="col-12">
                    <label class="form-label">{{ __('appointments.notes') }}</label>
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
