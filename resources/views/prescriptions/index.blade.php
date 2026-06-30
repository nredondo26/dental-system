@extends('layouts.app')

@section('title', __('prescriptions.title'))
@section('page-title', __('prescriptions.title') . ' — ' . $patient->full_name)

@section('page-actions')
    @can('prescriptions.create')
    <a href="{{ route('patients.prescriptions.create', $patient) }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>{{ __('prescriptions.new') }}
    </a>
    @endcan
    <a href="{{ route('patients.show', $patient) }}" class="btn btn-outline-secondary btn-sm ms-1">
        <i class="bi bi-arrow-left me-1"></i>{{ __('app.back') }}
    </a>
@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>{{ __('prescriptions.prescribed_at') }}</th>
                    <th>Doctor</th>
                    <th>{{ __('prescriptions.diagnosis') }}</th>
                    <th>Medicamentos</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($prescriptions as $rx)
                <tr>
                    <td>{{ $rx->prescribed_at->format('d/m/Y') }}</td>
                    <td>{{ $rx->doctor->name }}</td>
                    <td>{{ Str::limit($rx->diagnosis, 60) ?? '—' }}</td>
                    <td>{{ $rx->items->count() }} {{ Str::plural('med.', $rx->items->count()) }}</td>
                    <td class="text-end">
                        <a href="{{ route('patients.prescriptions.show', [$patient, $rx]) }}" class="btn btn-sm btn-outline-primary me-1">
                            <i class="bi bi-eye"></i>
                        </a>
                        <form method="POST" action="{{ route('patients.prescriptions.destroy', [$patient, $rx]) }}" class="d-inline"
                              onsubmit="return confirm('{{ __('app.confirm_delete') }}')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-5">
                        <i class="bi bi-capsule fs-1 d-block mb-2"></i>
                        {{ __('prescriptions.no_results') }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($prescriptions->hasPages())
    <div class="card-footer bg-white">{{ $prescriptions->links() }}</div>
    @endif
</div>
@endsection
