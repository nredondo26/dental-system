@extends('layouts.app')

@section('title', __('clinical.edit_clinical_record') . ' — ' . $patient->full_name)
@section('page-title', __('clinical.edit_clinical_record') . ': ' . $patient->full_name)

@section('page-actions')
    <a href="{{ route('patients.clinical_record.show', $patient) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>{{ __('app.back') }}
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('patients.clinical_record.update', $patient) }}">
    @csrf @method('PUT')

<div class="row g-3">
    {{-- Antecedentes médicos --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-danger text-white fw-bold">
                <i class="bi bi-heart-pulse me-2"></i>{{ __('clinical.medical_history') }}
            </div>
            <div class="card-body">
                @php
                $booleans = [
                    'has_hypertension' => __('clinical.hypertension'),
                    'has_diabetes'     => __('clinical.diabetes'),
                    'has_heart_disease'=> __('clinical.heart_disease'),
                    'has_coagulopathy' => __('clinical.coagulopathy'),
                    'has_hepatitis'    => __('clinical.hepatitis'),
                    'has_hiv'          => __('clinical.hiv'),
                    'is_pregnant'      => __('clinical.pregnant'),
                    'is_smoker'        => __('clinical.smoker'),
                    'is_alcoholic'     => __('clinical.alcoholic'),
                ];
                @endphp
                <div class="row g-2 mb-3">
                    @foreach($booleans as $field => $label)
                    <div class="col-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="{{ $field }}" value="1"
                                   id="{{ $field }}" @checked(old($field, $record->$field))>
                            <label class="form-check-label small" for="{{ $field }}">{{ $label }}</label>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mb-2">
                    <div class="form-check form-switch mb-1">
                        <input class="form-check-input" type="checkbox" name="has_allergies" value="1"
                               id="has_allergies" @checked(old('has_allergies', $record->has_allergies)) onchange="toggleDetail('allergies')">
                        <label class="form-check-label small fw-semibold text-danger" for="has_allergies">⚠ {{ __('clinical.allergies') }}</label>
                    </div>
                    <textarea name="allergies_detail" id="detail_allergies" class="form-control form-control-sm"
                              rows="2" placeholder="{{ __('clinical.allergies_placeholder') }}"
                              style="display:{{ $record->has_allergies ? '' : 'none' }}">{{ old('allergies_detail', $record->allergies_detail) }}</textarea>
                </div>
                <div class="mb-2">
                    <div class="form-check form-switch mb-1">
                        <input class="form-check-input" type="checkbox" name="under_medical_treatment" value="1"
                               id="under_medical_treatment" @checked(old('under_medical_treatment', $record->under_medical_treatment)) onchange="toggleDetail('medical')">
                        <label class="form-check-label small" for="under_medical_treatment">{{ __('clinical.under_medical_treatment') }}</label>
                    </div>
                    <textarea name="medical_treatment_detail" id="detail_medical" class="form-control form-control-sm"
                              rows="2" placeholder="{{ __('clinical.treatment_placeholder') }}"
                              style="display:{{ $record->under_medical_treatment ? '' : 'none' }}">{{ old('medical_treatment_detail', $record->medical_treatment_detail) }}</textarea>
                </div>
                <div class="mb-2">
                    <div class="form-check form-switch mb-1">
                        <input class="form-check-input" type="checkbox" name="takes_medications" value="1"
                               id="takes_medications" @checked(old('takes_medications', $record->takes_medications)) onchange="toggleDetail('meds')">
                        <label class="form-check-label small" for="takes_medications">{{ __('clinical.medications') }}</label>
                    </div>
                    <textarea name="medications_detail" id="detail_meds" class="form-control form-control-sm"
                              rows="2" placeholder="{{ __('clinical.medications_placeholder') }}"
                              style="display:{{ $record->takes_medications ? '' : 'none' }}">{{ old('medications_detail', $record->medications_detail) }}</textarea>
                </div>
                <div>
                    <label class="form-label small">{{ __('clinical.other') }}</label>
                    <textarea name="other_conditions" class="form-control form-control-sm" rows="2">{{ old('other_conditions', $record->other_conditions) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- Historia dental --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header fw-bold">
                <i class="bi bi-tooth me-2"></i>{{ __('clinical.dental_history') }}
            </div>
            <div class="card-body">
                <div class="row g-2 mb-3">
                    @foreach(['had_dental_surgery'=>'clinical.prior_dental_surgery','had_orthodontics'=>'clinical.prior_orthodontics','grinds_teeth'=>'clinical.bruxism'] as $field => $label)
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="{{ $field }}" value="1"
                                   id="{{ $field }}" @checked(old($field, $record->$field))>
                            <label class="form-check-label small" for="{{ $field }}">{{ __($label) }}</label>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div>
                    <label class="form-label small">{{ __('clinical.general_dental_history') }}</label>
                    <textarea name="dental_history" class="form-control form-control-sm" rows="4"
                              placeholder="{{ __('clinical.dental_history_placeholder') }}">{{ old('dental_history', $record->dental_history) }}</textarea>
                </div>
            </div>
        </div>
    </div>

    {{-- Examen clínico --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white fw-bold">
                <i class="bi bi-clipboard2-pulse me-2"></i>{{ __('clinical.clinical_exam') }}
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">{{ __('clinical.chief_complaint') }}</label>
                        <textarea name="chief_complaint" class="form-control" rows="2">{{ old('chief_complaint', $record->chief_complaint) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('clinical.extraoral') }}</label>
                        <textarea name="extraoral_exam" class="form-control" rows="3">{{ old('extraoral_exam', $record->extraoral_exam) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('clinical.intraoral') }}</label>
                        <textarea name="intraoral_exam" class="form-control" rows="3">{{ old('intraoral_exam', $record->intraoral_exam) }}</textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('clinical.gum_condition') }}</label>
                        <input type="text" name="gum_condition" class="form-control" value="{{ old('gum_condition', $record->gum_condition) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('clinical.tongue_condition') }}</label>
                        <input type="text" name="tongue_condition" class="form-control" value="{{ old('tongue_condition', $record->tongue_condition) }}">
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Odontograma interactivo --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white fw-bold">
                <i class="bi bi-grid-3x3 me-2"></i>{{ __('clinical.odontogram') }}
            </div>
            <div class="card-body">
                <p class="text-muted small mb-2">{{ __('clinical.odontogram_instructions') }}</p>
                <div class="d-flex flex-wrap gap-1 justify-content-center" id="odontogram-editor">
                    @php
                    $upperRight = range(18, 11);
                    $upperLeft  = range(21, 28);
                    $lowerLeft  = range(38, 31);
                    $lowerRight = range(41, 48);
                    $teethData  = ($record->odontogram ?? collect())->keyBy('tooth_number');
                    @endphp

                    @foreach([$upperRight, $upperLeft] as $quadrant)
                        @foreach($quadrant as $tooth)
                            @php $td = $teethData->get($tooth); @endphp
                            <div class="tooth-edit text-center p-1 border rounded {{ $td ? 'bg-warning' : 'bg-light' }}"
                                 style="width:42px; cursor:pointer"
                                 data-tooth="{{ $tooth }}"
                                 data-condition="{{ $td->condition ?? '' }}"
                                 data-treatment="{{ $td->treatment ?? '' }}"
                                 title="{{ __('clinical.tooth') }} {{ $tooth }}{{ $td ? ': '.$td->condition : '' }}">
                                <div style="font-size:.6rem">{{ $tooth }}</div>
                                <i class="bi bi-{{ $td ? 'square-fill' : 'square' }}"></i>
                            </div>
                        @endforeach
                        @if(!$loop->last)<div class="w-100"></div>@endif
                    @endforeach

                    <div class="w-100 border-top my-1"></div>

                    @foreach([$lowerLeft, $lowerRight] as $quadrant)
                        @foreach($quadrant as $tooth)
                            @php $td = $teethData->get($tooth); @endphp
                            <div class="tooth-edit text-center p-1 border rounded {{ $td ? 'bg-info' : 'bg-light' }}"
                                 style="width:42px; cursor:pointer"
                                 data-tooth="{{ $tooth }}"
                                 data-condition="{{ $td->condition ?? '' }}"
                                 data-treatment="{{ $td->treatment ?? '' }}"
                                 title="{{ __('clinical.tooth') }} {{ $tooth }}{{ $td ? ': '.$td->condition : '' }}">
                                <div style="font-size:.6rem">{{ $tooth }}</div>
                                <i class="bi bi-{{ $td ? 'square-fill' : 'square' }}"></i>
                            </div>
                        @endforeach
                    @endforeach
                </div>

                {{-- Panel de edición de diente seleccionado --}}
                <div class="row g-2 mt-3 p-3 bg-light rounded d-none" id="tooth-panel">
                    <div class="col-12">
                        <strong>{{ __('clinical.tooth') }} <span id="selected-tooth-num">—</span></strong>
                        <input type="hidden" name="selected_tooth" id="selected-tooth-input">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">{{ __('clinical.condition') }}</label>
                        <select id="tooth-condition" class="form-select form-select-sm">
                            <option value="">—</option>
                            @foreach(['caries','restauracion','extraccion','corona','endodoncia','implante','sellador','fractura','ausente'] as $c)
                                <option value="{{ $c }}">{{ __("clinical.condition_{$c}") }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">{{ __('clinical.treatment') }}</label>
                        <input type="text" id="tooth-treatment" class="form-control form-control-sm" placeholder="{{ __('clinical.treatment_example') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">{{ __('clinical.surfaces') }}</label>
                        <div class="d-flex gap-2">
                            @foreach(['M','D','O','V','L'] as $s)
                            <div class="form-check form-check-inline">
                                <input class="form-check-input tooth-surface" type="checkbox" value="{{ $s }}" id="surf-{{ $s }}">
                                <label class="form-check-label small" for="surf-{{ $s }}">{{ $s }}</label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label small">{{ __('clinical.notes') }}</label>
                        <input type="text" id="tooth-notes" class="form-control form-control-sm">
                    </div>
                    <div class="col-12">
                        <button type="button" id="tooth-save-btn" class="btn btn-sm btn-primary me-2">
                            <i class="bi bi-check"></i> {{ __('clinical.apply') }}
                        </button>
                        <button type="button" id="tooth-clear-btn" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-x"></i> {{ __('clinical.clear') }}
                        </button>
                    </div>
                </div>

                <div class="mt-2 text-end">
                    <button type="button" id="save-odontogram" class="btn btn-outline-info btn-sm">
                        <i class="bi bi-save me-1"></i>{{ __('clinical.save_odontogram') }}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <button class="btn btn-primary px-5">
            <i class="bi bi-check-lg me-1"></i>{{ __('app.save') }}
        </button>
        <a href="{{ route('patients.clinical_record.show', $patient) }}" class="btn btn-outline-secondary ms-2">
            {{ __('app.cancel') }}
        </a>
    </div>
</div>
</form>

{{-- Upload imagen --}}
@can('clinical_records.edit')
@if($record->id)
<div class="card mt-3" style="max-width:600px">
    <div class="card-header fw-bold"><i class="bi bi-images me-2"></i>{{ __('clinical.upload_image') }}</div>
    <div class="card-body">
        <form method="POST" action="{{ route('patients.clinical_record.images.store', $patient) }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-2">
                <div class="col-md-5">
                    <select name="type" class="form-select form-select-sm" required>
                        <option value="xray">{{ __('clinical.type_xray') }}</option>
                        <option value="photo">{{ __('clinical.type_photo') }}</option>
                        <option value="intraoral">{{ __('clinical.type_intraoral') }}</option>
                    </select>
                </div>
                <div class="col-md-7">
                    <input type="file" name="image" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf" required>
                </div>
                <div class="col-12">
                    <input type="text" name="description" class="form-control form-control-sm" placeholder="{{ __('clinical.description_optional') }}">
                </div>
                <div class="col-auto">
                    <button class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-upload me-1"></i>{{ __('clinical.upload') }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif
@endcan
@endsection

@push('scripts')
<script>
function toggleDetail(key) {
    const el = document.getElementById('detail_' + key);
    if (el) el.style.display = el.style.display === 'none' ? '' : 'none';
}

// Interactive odontogram
let selectedTooth = null;
const teethState = {};

document.querySelectorAll('.tooth-edit').forEach(el => {
    const num = parseInt(el.dataset.tooth);
    const cond = el.dataset.condition;
    teethState[num] = { condition: cond, treatment: el.dataset.treatment, surfaces: [], notes: '' };

    el.addEventListener('click', function() {
        selectedTooth = parseInt(this.dataset.tooth);
        document.getElementById('selected-tooth-num').textContent = selectedTooth;
        document.getElementById('selected-tooth-input').value = selectedTooth;
        const st = teethState[selectedTooth] || {};
        document.getElementById('tooth-condition').value = st.condition || '';
        document.getElementById('tooth-treatment').value = st.treatment || '';
        document.getElementById('tooth-notes').value = st.notes || '';
        document.querySelectorAll('.tooth-surface').forEach(cb => cb.checked = false);
        (st.surfaces || []).forEach(s => {
            const cb = document.querySelector(`#surf-\\3${s} `);
            if (cb) cb.checked = true;
        });
        document.getElementById('tooth-panel').classList.remove('d-none');
    });
});

document.getElementById('tooth-save-btn').addEventListener('click', function() {
    if (!selectedTooth) return;
    const condition = document.getElementById('tooth-condition').value;
    const treatment = document.getElementById('tooth-treatment').value;
    const notes = document.getElementById('tooth-notes').value;
    const surfaces = [];
    document.querySelectorAll('.tooth-surface:checked').forEach(cb => surfaces.push(cb.value));

    teethState[selectedTooth] = { condition, treatment, surfaces, notes };

    const cell = document.querySelector(`.tooth-edit[data-tooth="${selectedTooth}"]`);
    if (cell) {
        cell.dataset.condition = condition;
        cell.dataset.treatment = treatment;
        const icon = cell.querySelector('i');
        if (condition) {
            cell.className = cell.className.replace(/bg-\w+/g, 'bg-warning');
            icon.className = 'bi bi-square-fill';
        } else {
            cell.className = cell.className.replace(/bg-\w+/g, 'bg-light');
            icon.className = 'bi bi-square';
        }
        cell.title = `{{ __('clinical.tooth') }} ${selectedTooth}${condition ? ': '+condition : ''}`;
    }
});

document.getElementById('tooth-clear-btn').addEventListener('click', function() {
    if (!selectedTooth) return;
    teethState[selectedTooth] = { condition: '', treatment: '', surfaces: [], notes: '' };
    document.getElementById('tooth-condition').value = '';
    document.getElementById('tooth-treatment').value = '';
    document.getElementById('tooth-notes').value = '';
    document.querySelectorAll('.tooth-surface').forEach(cb => cb.checked = false);

    const cell = document.querySelector(`.tooth-edit[data-tooth="${selectedTooth}"]`);
    if (cell) {
        cell.dataset.condition = '';
        cell.dataset.treatment = '';
        cell.className = cell.className.replace(/bg-\w+/g, 'bg-light');
        cell.querySelector('i').className = 'bi bi-square';
        cell.title = `{{ __('clinical.tooth') }} ${selectedTooth}`;
    }
});

document.getElementById('save-odontogram').addEventListener('click', function() {
    const teeth = [];
    for (const [num, data] of Object.entries(teethState)) {
        if (data.condition || data.treatment) {
            teeth.push({
                tooth_number: parseInt(num),
                condition: data.condition || null,
                treatment: data.treatment || null,
                surfaces: data.surfaces?.length ? data.surfaces : null,
                notes: data.notes || null,
            });
        }
    }

    fetch('{{ route("patients.clinical_record.odontogram.update", $patient) }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ teeth })
    })
    .then(r => {
        if (!r.ok) return r.text().then(t => { throw new Error(t.substring(0,200)); });
        return r.json();
    })
    .then(d => {
        if (d.ok) alert('{{ __('clinical.odontogram_saved') }}');
    })
    .catch(e => alert('{{ __('clinical.odontogram_error') }} ' + e.message));
});
</script>
@endpush
