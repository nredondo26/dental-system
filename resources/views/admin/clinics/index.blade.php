@extends('layouts.app')

@section('title', __('nav.clinics'))
@section('page-title', __('nav.clinics'))

@section('page-actions')
    <a href="{{ route('admin.clinics.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nueva clínica
    </a>
@endsection

@section('content')
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Nombre</th><th>Slug</th><th>Pacientes</th><th>Usuarios</th><th>Estado</th><th></th></tr>
            </thead>
            <tbody>
                @forelse($clinics as $clinic)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $clinic->name }}</div>
                        <div class="text-muted small">{{ $clinic->email }}</div>
                    </td>
                    <td><code>{{ $clinic->slug }}</code></td>
                    <td>{{ $clinic->patients_count }}</td>
                    <td>{{ $clinic->users_count }}</td>
                    <td>
                        <span class="badge {{ $clinic->active ? 'bg-success' : 'bg-secondary' }}">
                            {{ $clinic->active ? __('app.active') : __('app.inactive') }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('admin.clinics.edit', $clinic) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="{{ route('admin.clinics.settings', $clinic) }}" class="btn btn-sm btn-outline-primary ms-1">
                            <i class="bi bi-gear"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-5">No hay clínicas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($clinics->hasPages())
    <div class="card-footer bg-white">{{ $clinics->links() }}</div>
    @endif
</div>
@endsection
