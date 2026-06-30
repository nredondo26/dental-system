@extends('layouts.app')

@section('title', 'Editar clínica')
@section('page-title', 'Editar — ' . $clinic->name)

@section('page-actions')
    <a href="{{ route('admin.clinics.index') }}" class="btn btn-outline-secondary btn-sm me-2">
        <i class="bi bi-arrow-left me-1"></i>{{ __('app.back') }}
    </a>
    <a href="{{ route('admin.clinics.settings', $clinic) }}" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-gear me-1"></i>Configuración
    </a>
@endsection

@section('content')
<div class="card" style="max-width:720px">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.clinics.update', $clinic) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('admin.clinics._form', ['clinic' => $clinic])
            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary px-4">{{ __('app.save') }}</button>
                <a href="{{ route('admin.clinics.index') }}" class="btn btn-outline-secondary">{{ __('app.cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection
