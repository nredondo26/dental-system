@extends('layouts.app')

@section('title', __('appointments.title'))
@section('page-title', __('appointments.title'))

@section('page-actions')
    <a href="{{ route('appointments.calendar') }}" class="btn btn-outline-primary btn-sm me-2">
        <i class="bi bi-calendar3 me-1"></i>{{ __('appointments.calendar') }}
    </a>
    @can('appointments.create')
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalNewAppointment">
        <i class="bi bi-plus-lg me-1"></i>{{ __('appointments.new') }}
    </button>
    @endcan
@endsection

@section('content')
{{-- Filters --}}
<form class="row g-2 mb-3" method="GET">
    <div class="col-md-3">
        <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
    </div>
    <div class="col-md-3">
        <select name="doctor_id" class="form-select form-select-sm">
            <option value="">{{ __('appointments.all_doctors') }}</option>
            @foreach($doctors as $doc)
                <option value="{{ $doc->id }}" @selected(request('doctor_id') == $doc->id)>{{ $doc->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <select name="status" class="form-select form-select-sm">
            <option value="">{{ __('appointments.all_statuses') }}</option>
            @foreach(['scheduled','confirmed','in_progress','completed','cancelled','no_show'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ __('appointments.status.' . $s) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-sm btn-outline-secondary">{{ __('appointments.filter') }}</button>
        <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-ghost text-muted ms-1">✕</a>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>{{ __('appointments.date') }}</th>
                    <th>{{ __('appointments.patient') }}</th>
                    <th>{{ __('appointments.doctor') }}</th>
                    <th>{{ __('appointments.reason') }}</th>
                    <th>{{ __('appointments.status.scheduled') }}</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($appointments as $apt)
                <tr>
                    <td>
                        <div class="fw-semibold small">{{ $apt->start_at->format('d/m/Y') }}</div>
                        <div class="text-muted" style="font-size:.75rem">{{ $apt->start_at->format('H:i') }} – {{ $apt->end_at->format('H:i') }}</div>
                    </td>
                    <td>
                        <a href="{{ route('patients.show', $apt->patient) }}" class="text-decoration-none">
                            {{ $apt->patient->full_name }}
                        </a>
                    </td>
                    <td>{{ $apt->doctor->name }}</td>
                    <td class="text-muted small">{{ Str::limit($apt->reason ?? $apt->title, 40) }}</td>
                    <td>
                        @php
                            $color = match($apt->status) {
                                'completed' => 'success', 'cancelled','no_show' => 'danger',
                                'confirmed' => 'info', 'in_progress' => 'warning', default => 'primary'
                            };
                        @endphp
                        <span class="badge bg-{{ $color }}">{{ __('appointments.status.' . $apt->status) }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('appointments.show', $apt) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-5">
                        <i class="bi bi-calendar-x fs-1 d-block mb-2"></i>
                        No hay citas que mostrar.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($appointments->hasPages())
    <div class="card-footer bg-white">
        {{ $appointments->links() }}
    </div>
    @endif
</div>

@include('appointments._modal_create')
@endsection
