@extends('layouts.app')

@section('title', __('nav.clinical_record') . ' - ' . $patient->full_name)
@section('page-title', __('nav.clinical_record') . ': ' . $patient->full_name)

@section('page-actions')
    @can('clinical_records.edit')
    <a href="{{ route('patients.clinical_record.edit', $patient) }}" class="btn btn-primary">
        <i class="bi bi-pencil me-1"></i>{{ __('app.edit') }}
    </a>
    @endcan
@endsection

@section('content')
<div class="row g-3">
    {{-- Antecedentes médicos --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-danger text-white fw-bold">
                <i class="bi bi-heart-pulse me-2"></i>{{ __('clinical.medical_history') }}
            </div>
            <div class="card-body">
                <div class="row g-2">
                    @php
                        $conditions = [
                            'has_hypertension' => 'clinical.hypertension',
                            'has_diabetes'     => 'clinical.diabetes',
                            'has_heart_disease'=> 'clinical.heart_disease',
                            'has_coagulopathy' => 'clinical.coagulopathy',
                            'has_hepatitis'    => 'clinical.hepatitis',
                            'has_hiv'          => 'clinical.hiv',
                            'is_pregnant'      => 'clinical.pregnant',
                            'is_smoker'        => 'clinical.smoker',
                            'is_alcoholic'     => 'clinical.alcoholic',
                        ];
                    @endphp
                    @foreach($conditions as $field => $label)
                    <div class="col-6">
                        <span class="badge {{ $record->$field ? 'bg-danger' : 'bg-light text-muted' }} w-100 py-2">
                            <i class="bi bi-{{ $record->$field ? 'check-circle-fill' : 'x-circle' }} me-1"></i>
                            {{ __($label) }}
                        </span>
                    </div>
                    @endforeach
                </div>

                @if($record->has_allergies)
                <div class="mt-3 p-2 bg-danger bg-opacity-10 rounded">
                    <strong>⚠ {{ __('clinical.allergies') }}:</strong> {{ $record->allergies_detail }}
                </div>
                @endif

                @if($record->takes_medications)
                <div class="mt-2 p-2 bg-warning bg-opacity-10 rounded">
                    <strong>{{ __('clinical.medications') }}:</strong> {{ $record->medications_detail }}
                </div>
                @endif

                @if($record->other_conditions)
                <div class="mt-2"><strong>{{ __('clinical.other') }}:</strong> {{ $record->other_conditions }}</div>
                @endif
            </div>
        </div>
    </div>

    {{-- Examen clínico --}}
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header bg-primary text-white fw-bold">
                <i class="bi bi-clipboard2-pulse me-2"></i>{{ __('clinical.clinical_exam') }}
            </div>
            <div class="card-body">
                <h6 class="text-muted small">{{ __('clinical.chief_complaint') }}</h6>
                <p>{{ $record->chief_complaint ?? '—' }}</p>

                <h6 class="text-muted small">{{ __('clinical.extraoral') }}</h6>
                <p>{{ $record->extraoral_exam ?? '—' }}</p>

                <h6 class="text-muted small">{{ __('clinical.intraoral') }}</h6>
                <p>{{ $record->intraoral_exam ?? '—' }}</p>

                <div class="row">
                    <div class="col-6">
                        <h6 class="text-muted small">{{ __('clinical.gum') }}</h6>
                        <p>{{ $record->gum_condition ?? '—' }}</p>
                    </div>
                    <div class="col-6">
                        <h6 class="text-muted small">{{ __('clinical.tongue') }}</h6>
                        <p>{{ $record->tongue_condition ?? '—' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Odontograma simplificado --}}
    <div class="col-12">
        <div class="card">
            <div class="card-header fw-bold">
                <i class="bi bi-grid-3x3 me-2"></i>{{ __('clinical.odontogram') }}
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <div class="d-flex flex-wrap gap-1 justify-content-center" id="odontogram-display">
                        @php
                        // FDI notation - Cuadrante superior derecho 18-11, superior izquierdo 21-28
                        $upperRight = range(18, 11);
                        $upperLeft  = range(21, 28);
                        $lowerLeft  = range(38, 31);
                        $lowerRight = range(41, 48);
                        $teethData  = $record->odontogram->keyBy('tooth_number');
                        @endphp

                        @foreach([$upperRight, $upperLeft] as $quadrant)
                            @foreach($quadrant as $tooth)
                                @php $data = $teethData->get($tooth); @endphp
                                <div class="tooth-cell text-center p-1 border rounded {{ $data ? 'bg-warning' : '' }}"
                                     style="width:40px; cursor:pointer" title="{{ $tooth }}{{ $data ? ': ' . $data->condition : '' }}">
                                    <div style="font-size:.65rem">{{ $tooth }}</div>
                                    <i class="bi bi-square{{ $data ? '-fill text-warning' : '' }}"></i>
                                </div>
                            @endforeach
                            @if(!$loop->last)<div class="w-100"></div>@endif
                        @endforeach

                        <div class="w-100 border-top my-2"></div>

                        @foreach([$lowerLeft, $lowerRight] as $quadrant)
                            @foreach($quadrant as $tooth)
                                @php $data = $teethData->get($tooth); @endphp
                                <div class="tooth-cell text-center p-1 border rounded {{ $data ? 'bg-info' : '' }}"
                                     style="width:40px; cursor:pointer" title="{{ $tooth }}{{ $data ? ': ' . $data->condition : '' }}">
                                    <div style="font-size:.65rem">{{ $tooth }}</div>
                                    <i class="bi bi-square{{ $data ? '-fill text-info' : '' }}"></i>
                                </div>
                            @endforeach
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Imágenes / Radiografías --}}
    @if($record->images && $record->images->count())
    <div class="col-12">
        <div class="card">
            <div class="card-header fw-bold">
                <i class="bi bi-images me-2"></i>{{ __('clinical.images') }}
            </div>
            <div class="card-body">
                <div class="row g-2">
                    @foreach($record->images as $img)
                    <div class="col-sm-6 col-md-3">
                        <div class="card h-100">
                            <img src="{{ asset('storage/' . $img->path) }}" class="card-img-top" style="height:150px;object-fit:cover">
                            <div class="card-body p-2">
                                <div class="small fw-semibold">{{ __('clinical.type_' . $img->type) }}</div>
                                <div class="text-muted" style="font-size:.75rem">{{ $img->description }}</div>
                                <div class="text-muted" style="font-size:.7rem">{{ $img->taken_at?->format('d/m/Y') }}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
