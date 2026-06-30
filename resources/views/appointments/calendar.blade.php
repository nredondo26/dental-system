@extends('layouts.app')

@section('title', __('appointments.calendar'))
@section('page-title', __('appointments.calendar'))

@section('page-actions')
    <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary btn-sm me-2">
        <i class="bi bi-list-ul me-1"></i>{{ __('appointments.list') }}
    </a>
    @can('appointments.create')
    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalNewAppointment">
        <i class="bi bi-plus-lg me-1"></i>{{ __('appointments.new') }}
    </button>
    @endcan
@endsection

@push('styles')
<style>
    #calendar { min-height: 650px; }
    .fc-event { cursor: pointer; border-radius: 4px; }
</style>
@endpush

@section('content')
<div class="card">
    <div class="card-body p-3">
        <div id="calendar"></div>
    </div>
</div>

@include('appointments._modal_create')
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
        initialView: 'timeGridWeek',
        locale: '{{ app()->getLocale() }}',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        slotMinTime: '07:00:00',
        slotMaxTime: '21:00:00',
        allDaySlot: false,
        height: 'auto',
        events: {
            url: '{{ route("appointments.calendar-events") }}',
            extraParams: function() {
                return { doctor_id: document.getElementById('doctorFilter')?.value ?? '' };
            }
        },
        eventClick: function(info) {
            if (info.event.url) {
                info.jsEvent.preventDefault();
                window.location.href = info.event.url;
            }
        },
        eventDidMount: function(info) {
            info.el.title = info.event.title;
        }
    });
    calendar.render();
});
</script>
@endpush
