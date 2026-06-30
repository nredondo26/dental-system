@extends('layouts.app')

@section('title', __('prescriptions.new'))
@section('page-title', __('prescriptions.new') . ' — ' . $patient->full_name)

@section('page-actions')
    <a href="{{ route('patients.prescriptions.index', $patient) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>{{ __('app.back') }}
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('patients.prescriptions.store', $patient) }}">
    @csrf

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Doctor *</label>
                            <select name="doctor_id" class="form-select select2" required>
                                <option value="">{{ __('app.select') }}</option>
                                @foreach($doctors as $doc)
                                    <option value="{{ $doc->id }}" @selected(old('doctor_id') == $doc->id)>{{ $doc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">{{ __('prescriptions.prescribed_at') }} *</label>
                            <input type="date" name="prescribed_at" class="form-control" value="{{ old('prescribed_at', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('prescriptions.diagnosis') }}</label>
                            <textarea name="diagnosis" class="form-control" rows="2">{{ old('diagnosis') }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">{{ __('prescriptions.notes') }}</label>
                            <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Medicamentos --}}
            <div class="card">
                <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0"><i class="bi bi-capsule me-2"></i>{{ __('prescriptions.medication') }}</h6>
                </div>
                <div class="card-body">
                    <div id="rx-items">
                        <div class="row g-2 mb-2 rx-item">
                            <div class="col-md-4">
                                <select name="items[0][medication_id]" class="form-control form-control-sm medication-select" style="width:100%">
                                    <option value="">{{ __('app.select') }}</option>
                                </select>
                                <input type="hidden" name="items[0][medication_text]" class="medication-text">
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="items[0][dosage]" class="form-control form-control-sm" placeholder="{{ __('prescriptions.dosage') }}" required>
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="items[0][frequency]" class="form-control form-control-sm" placeholder="{{ __('prescriptions.frequency') }}" required>
                            </div>
                            <div class="col-md-2">
                                <input type="text" name="items[0][duration]" class="form-control form-control-sm" placeholder="{{ __('prescriptions.duration') }}" required>
                            </div>
                            <div class="col-md-2 d-flex align-items-center">
                                <button type="button" class="btn btn-sm text-danger remove-rx-item" style="display:none">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="addRxItem" class="btn btn-sm btn-outline-primary mt-2">
                        <i class="bi bi-plus"></i> {{ __('prescriptions.add_item') }}
                    </button>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">{{ __('app.summary') }}</h6>
                    <p class="text-muted small mb-3">Registre los medicamentos recetados al paciente.</p>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-lg me-1"></i>{{ __('app.save') }}
                    </button>
                    <a href="{{ route('patients.prescriptions.index', $patient) }}" class="btn btn-outline-secondary w-100 mt-2">
                        {{ __('app.cancel') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
$(function () {
    function initSelect2(el) {
        if ($(el).hasClass('select2-hidden-accessible')) $(el).select2('destroy');
        $(el).select2({
            theme: 'bootstrap-5',
            ajax: {
                url: '{{ route("medications.search") }}',
                dataType: 'json',
                delay: 250,
                data: function (params) { return { q: params.term }; },
                processResults: function (data) {
                    return { results: data.map(function (m) { return { id: m.id, text: m.name + (m.generic_name ? ' (' + m.generic_name + ')' : '') + ' — ' + m.presentation }; }) };
                },
                cache: true
            },
            minimumInputLength: 1,
            placeholder: '{{ __("prescriptions.medication") }}',
            allowClear: true,
            tags: true,
            createTag: function (params) {
                return { id: 'new__' + params.term, text: params.term, isNew: true };
            }
        });
    }

    let rxIndex = 1;
    $('#addRxItem').on('click', function () {
        const idx = rxIndex++;
        const row = $(`
            <div class="row g-2 mb-2 rx-item">
                <div class="col-md-4">
                    <select name="items[${idx}][medication_id]" class="form-control form-control-sm medication-select" style="width:100%">
                        <option value="">{{ __('app.select') }}</option>
                    </select>
                    <input type="hidden" name="items[${idx}][medication_text]" class="medication-text">
                </div>
                <div class="col-md-2"><input type="text" name="items[${idx}][dosage]" class="form-control form-control-sm" placeholder="{{ __('prescriptions.dosage') }}" required></div>
                <div class="col-md-2"><input type="text" name="items[${idx}][frequency]" class="form-control form-control-sm" placeholder="{{ __('prescriptions.frequency') }}" required></div>
                <div class="col-md-2"><input type="text" name="items[${idx}][duration]" class="form-control form-control-sm" placeholder="{{ __('prescriptions.duration') }}" required></div>
                <div class="col-md-2 d-flex align-items-center">
                    <button type="button" class="btn btn-sm text-danger remove-rx-item"><i class="bi bi-trash"></i></button>
                </div>
            </div>`);
        $('#rx-items').append(row);
        initSelect2(row.find('.medication-select'));
    });

    $('#rx-items').on('click', '.remove-rx-item', function () {
        const item = $(this).closest('.rx-item');
        item.find('.medication-select').select2('destroy');
        item.remove();
    });

    // Init first row
    initSelect2($('.medication-select').first());

    $(document).on('select2:select', '.medication-select', function (e) {
        const row = $(this).closest('.rx-item');
        const data = e.params.data;
        if (data.isNew) {
            row.find('.medication-text').val(data.text);
            $(this).val(null).trigger('change');
        } else {
            row.find('.medication-text').val(data.text.split(' — ')[0]);
        }
    });
});
</script>
@endpush
