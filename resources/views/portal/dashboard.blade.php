@extends('portal.layout')

@section('title', __('portal.dashboard'))
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">{{ __('portal.welcome', ['name' => $patient->full_name]) }}</h4>
    <a href="{{ route('portal.book') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>{{ __('portal.book_appointment') }}
    </a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card text-center p-4 h-100">
            <img src="https://ui-avatars.com/api/?name={{ urlencode($patient->full_name) }}&size=80&background=0d6efd&color=fff"
                 class="rounded-circle mx-auto mb-3" width="80" height="80">
            <h5 class="fw-bold">{{ $patient->full_name }}</h5>
            <div class="text-muted small">{{ __('portal.mrn') }}: {{ $patient->code ?? '—' }}</div>
            @if($patient->age)
                <span class="badge bg-primary mt-2">{{ $patient->age }} {{ __('portal.age') }}</span>
            @endif
            @if($patient->blood_type)
                <span class="badge bg-danger mt-1">{{ $patient->blood_type }}</span>
            @endif
        </div>
    </div>
    <div class="col-md-8">
        <div class="card h-100">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold mb-0"><i class="bi bi-calendar-check me-2 text-primary"></i>{{ __('portal.next_appointment') }}</h6>
            </div>
            <div class="card-body">
                @if($nextAppointment)
                <div class="d-flex align-items-center p-3 bg-light rounded">
                    <div class="text-center me-4">
                        <div class="fs-3 fw-bold text-primary">{{ $nextAppointment->start_at->format('d') }}</div>
                        <div class="small text-muted">{{ $nextAppointment->start_at->format('M') }}</div>
                    </div>
                    <div>
                        <div class="fw-semibold">{{ $nextAppointment->start_at->format('l, H:i') }}</div>
                        <div class="text-muted small">{{ $nextAppointment->doctor->name }}</div>
                        @if($nextAppointment->reason)
                            <div class="text-muted small">{{ $nextAppointment->reason }}</div>
                        @endif
                    </div>
                    <div class="ms-auto d-flex align-items-center gap-2">
                        <span class="badge bg-{{ $nextAppointment->status === 'confirmed' ? 'success' : 'warning' }} fs-6">
                            {{ __('appointments.status.' . $nextAppointment->status) }}
                        </span>
                        @if(in_array($nextAppointment->status, ['scheduled', 'confirmed']))
                        <a href="{{ route('portal.appointments.reschedule', $nextAppointment) }}" class="btn btn-sm btn-outline-primary" title="Reagendar">
                            <i class="bi bi-calendar-check"></i>
                        </a>
                        <form method="POST" action="{{ route('portal.appointments.cancel', $nextAppointment) }}" class="d-inline">
                            @csrf
                            <input type="hidden" name="reason" id="cancel-reason-next">
                            <button type="button" class="btn btn-sm btn-outline-danger" title="Cancelar"
                                    onclick="cancelWithReason('next')">
                                <i class="bi bi-x-circle"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
                @else
                <div class="text-center text-muted py-4">
                    <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>
                    <p>{{ __('portal.no_appointments') }}</p>
                    <a href="{{ route('portal.book') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>{{ __('portal.book_appointment') }}
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Últimas citas --}}
<div class="card">
    <div class="card-header bg-white border-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2 text-secondary"></i>{{ __('portal.appointment_history') }}</h6>
        <a href="{{ route('portal.appointments') }}" class="btn btn-sm btn-outline-primary">{{ __('app.details') }}</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('portal.date') }}</th>
                    <th>{{ __('portal.doctor') }}</th>
                    <th>{{ __('portal.reason') }}</th>
                    <th>{{ __('portal.status') }}</th>
                    <th>{{ __('appointments.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $apt)
                <tr>
                    <td>{{ $apt->start_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $apt->doctor->name }}</td>
                    <td>{{ $apt->reason ?? '—' }}</td>
                    <td>
                        @php $c = match($apt->status) { 'completed' => 'success', 'cancelled' => 'danger', 'confirmed' => 'info', 'in_progress' => 'warning', default => 'primary' }; @endphp
                        <span class="badge bg-{{ $c }}">{{ __('appointments.status.' . $apt->status) }}</span>
                    </td>
                    <td>
                        @if(in_array($apt->status, ['scheduled', 'confirmed']))
                        <div class="d-flex gap-1">
                            <a href="{{ route('portal.appointments.reschedule', $apt) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-calendar-check"></i>
                            </a>
                            <form method="POST" action="{{ route('portal.appointments.cancel', $apt) }}" class="d-inline">
                                @csrf
                                <input type="hidden" name="reason" id="cancel-reason-h-{{ $apt->id }}">
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        onclick="cancelWithReason('h-{{ $apt->id }}')">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                            </form>
                        </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">{{ __('portal.no_appointments') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
function cancelWithReason(id) {
    const reason = prompt('Motivo de cancelación (opcional):');
    if (reason !== null) {
        document.getElementById('cancel-reason-' + id).value = reason || '';
        document.getElementById('cancel-reason-' + id).closest('form').submit();
    }
}
</script>
@endpush
@endsection
