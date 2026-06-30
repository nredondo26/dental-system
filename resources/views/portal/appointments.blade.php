@extends('portal.layout')

@section('title', __('portal.my_appointments'))
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">{{ __('portal.my_appointments') }}</h4>
    <a href="{{ route('portal.book') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>{{ __('portal.book_appointment') }}
    </a>
</div>

<div class="card">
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
                    <td>
                        <div class="fw-semibold">{{ $apt->start_at->format('d/m/Y') }}</div>
                        <div class="text-muted small">{{ $apt->start_at->format('H:i') }} - {{ $apt->end_at->format('H:i') }}</div>
                    </td>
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
                                <input type="hidden" name="reason" id="cancel-reason-{{ $apt->id }}">
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        onclick="cancelWithReason({{ $apt->id }})">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                            </form>
                        </div>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-5">
                    <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>
                    {{ __('portal.no_appointments') }}
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($appointments->hasPages())
    <div class="card-footer bg-white">{{ $appointments->links() }}</div>
    @endif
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
