@extends('layouts.app')

@section('title', __('prescriptions.show'))
@section('page-title', __('prescriptions.show') . ' — ' . $patient->full_name)

@section('page-actions')
    <a href="{{ route('patients.prescriptions.index', $patient) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>{{ __('app.back') }}
    </a>
    <a href="{{ route('patients.prescriptions.pdf', [$patient, $prescription]) }}" class="btn btn-outline-primary btn-sm ms-1">
        <i class="bi bi-file-pdf me-1"></i>{{ __('app.pdf') }}
    </a>
    <form method="POST" action="{{ route('patients.prescriptions.destroy', [$patient, $prescription]) }}" class="d-inline"
          onsubmit="return confirm('{{ __('app.confirm_delete') }}')">
        @csrf @method('DELETE')
        <button class="btn btn-outline-danger btn-sm ms-1"><i class="bi bi-trash me-1"></i>{{ __('app.delete') }}</button>
    </form>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between mb-3">
                    <div>
                        <h5 class="fw-bold mb-1">Receta médica</h5>
                        <div class="text-muted small">{{ $prescription->prescribed_at->format('d/m/Y') }}</div>
                    </div>
                    <div class="text-end">
                        <div class="small text-muted">Doctor</div>
                        <div class="fw-semibold">{{ $prescription->doctor->name }}</div>
                    </div>
                </div>

                @if($prescription->diagnosis)
                <div class="mb-3 p-3 bg-light rounded">
                    <strong class="small text-muted">{{ __('prescriptions.diagnosis') }}:</strong>
                    <p class="mb-0 mt-1">{{ $prescription->diagnosis }}</p>
                </div>
                @endif

                <table class="table table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('prescriptions.medication') }}</th>
                            <th>{{ __('prescriptions.dosage') }}</th>
                            <th>{{ __('prescriptions.frequency') }}</th>
                            <th>{{ __('prescriptions.duration') }}</th>
                            <th>{{ __('prescriptions.instructions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($prescription->items as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->medication }}</td>
                            <td>{{ $item->dosage }}</td>
                            <td>{{ $item->frequency }}</td>
                            <td>{{ $item->duration }}</td>
                            <td>{{ $item->instructions ?? '—' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($prescription->notes)
                <p class="text-muted small mt-2 mb-0"><strong>Notas:</strong> {{ $prescription->notes }}</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-body text-center">
                <i class="bi bi-capsule fs-1 text-primary mb-2 d-block"></i>
                <div class="fw-bold">{{ $prescription->items->count() }} medicamento(s)</div>
                <div class="text-muted small">Recetado por {{ $prescription->doctor->name }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
