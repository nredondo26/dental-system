@extends('layouts.app')

@section('title', __('appointments.title'))
@section('page-title', __('appointments.title') . ' #' . $appointment->id)

@section('page-actions')
    <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>{{ __('app.back') }}
    </a>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3"><i class="bi bi-calendar-event me-2 text-primary"></i>Detalle de la cita</h6>
                <dl class="row mb-0">
                    <dt class="col-sm-4 text-muted small">{{ __('appointments.patient') }}</dt>
                    <dd class="col-sm-8">
                        <a href="{{ route('patients.show', $appointment->patient) }}">{{ $appointment->patient->full_name }}</a>
                    </dd>
                    <dt class="col-sm-4 text-muted small">{{ __('appointments.doctor') }}</dt>
                    <dd class="col-sm-8">{{ $appointment->doctor->name }}</dd>
                    <dt class="col-sm-4 text-muted small">{{ __('appointments.date') }}</dt>
                    <dd class="col-sm-8">{{ $appointment->start_at->format('d/m/Y H:i') }} – {{ $appointment->end_at->format('H:i') }}</dd>
                    <dt class="col-sm-4 text-muted small">{{ __('appointments.reason') }}</dt>
                    <dd class="col-sm-8">{{ $appointment->reason ?? '—' }}</dd>
                    <dt class="col-sm-4 text-muted small">Estado</dt>
                    <dd class="col-sm-8">
                        @php $color = match($appointment->status) { 'completed'=>'success','cancelled','no_show'=>'danger','confirmed'=>'info','in_progress'=>'warning',default=>'primary' }; @endphp
                        <span class="badge bg-{{ $color }}">{{ __('appointments.status.' . $appointment->status) }}</span>
                    </dd>
                    @if($appointment->notes)
                    <dt class="col-sm-4 text-muted small">{{ __('appointments.notes') }}</dt>
                    <dd class="col-sm-8">{{ $appointment->notes }}</dd>
                    @endif
                </dl>
            </div>
        </div>

        @if($appointment->treatments->count())
        <div class="card">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0"><i class="bi bi-clipboard2-pulse me-2 text-success"></i>Tratamientos</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Servicio</th><th>Doctor</th><th>Fecha</th><th>Monto</th></tr></thead>
                    <tbody>
                        @foreach($appointment->treatments as $t)
                        <tr>
                            <td>{{ $t->service?->name ?? $t->description }}</td>
                            <td>{{ $t->doctor->name }}</td>
                            <td>{{ $t->performed_at?->format('d/m/Y') }}</td>
                            <td>{{ currency_format($t->price) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>

    @can('appointments.edit')
    <div class="col-lg-5">
        {{-- Acciones rápidas de estado --}}
        <div class="card mb-3">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0"><i class="bi bi-lightning me-2 text-warning"></i>Acciones rápidas</h6>
            </div>
            <div class="card-body">
                <div class="d-flex flex-wrap gap-2">
                    @foreach(['confirmed','in_progress','completed','cancelled','no_show'] as $s)
                        @if($appointment->status !== $s)
                        <button class="btn btn-sm btn-outline-{{ match($s) { 'confirmed' => 'info', 'in_progress' => 'warning', 'completed' => 'success', 'cancelled' => 'danger', 'no_show' => 'secondary', default => 'primary' } }}"
                                onclick="quickStatus('{{ $s }}', '{{ __('appointments.status.' . $s) }}')">
                            <i class="bi bi-{{ match($s) { 'confirmed' => 'check-circle', 'in_progress' => 'play-circle', 'completed' => 'check-all', 'cancelled' => 'x-circle', 'no_show' => 'dash-circle' } }} me-1"></i>
                            {{ __('appointments.status.' . $s) }}
                        </button>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0"><i class="bi bi-pencil me-2"></i>Editar cita</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('appointments.update', $appointment) }}">
                    @csrf @method('PUT')
                    <div class="mb-2">
                        <label class="form-label small">Inicio</label>
                        <input type="datetime-local" name="start_at" class="form-control form-control-sm"
                               value="{{ $appointment->start_at->format('Y-m-d\TH:i') }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Fin</label>
                        <input type="datetime-local" name="end_at" class="form-control form-control-sm"
                               value="{{ $appointment->end_at->format('Y-m-d\TH:i') }}" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Estado</label>
                        <select name="status" class="form-select form-select-sm">
                            @foreach(['scheduled','confirmed','in_progress','completed','cancelled','no_show'] as $s)
                                <option value="{{ $s }}" @selected($appointment->status === $s)>{{ __('appointments.status.' . $s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Notas / Motivo de cancelación</label>
                        <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="Ej: Cancelado por el paciente, reagendar...">{{ $appointment->notes }}</textarea>
                    </div>
                    <button class="btn btn-primary w-100 btn-sm">{{ __('app.save') }}</button>
                </form>
                @can('appointments.delete')
                <form method="POST" action="{{ route('appointments.destroy', $appointment) }}" class="mt-2"
                      onsubmit="return confirm('{{ __('app.confirm_delete') }}')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger w-100 btn-sm">
                        <i class="bi bi-trash me-1"></i>Eliminar cita
                    </button>
                </form>
                @endcan
            </div>
        </div>
    </div>
    @endcan
</div>
@endsection

@push('scripts')
<form method="POST" id="quickStatusForm" class="d-none">
    @csrf @method('PATCH')
    <input type="hidden" name="status" id="quickStatusInput">
    <input type="hidden" name="notes" id="quickStatusNotes">
</form>
<script>
function quickStatus(status, label) {
    let reason = '';
    if (status === 'cancelled' || status === 'no_show') {
        reason = prompt('Motivo de ' + label.toLowerCase() + ':');
        if (reason === null) return;
    }
    document.getElementById('quickStatusInput').value = status;
    document.getElementById('quickStatusNotes').value = reason || '';
    const form = document.getElementById('quickStatusForm');
    form.action = '{{ route("appointments.update-status", $appointment) }}';
    form.submit();
}
</script>
@endpush
