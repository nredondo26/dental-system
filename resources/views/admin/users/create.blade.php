@extends('layouts.app')

@section('title', 'Nuevo usuario')
@section('page-title', 'Nuevo usuario')

@section('page-actions')
    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>{{ __('app.back') }}
    </a>
@endsection

@section('content')
<div class="card" style="max-width:600px">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nombre *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Correo *</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Contraseña *</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Confirmar contraseña *</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Teléfono</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Rol *</label>
                    <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                        <option value="">{{ __('app.select') }}</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" @selected(old('role') === $role->name)>{{ ucfirst($role->name) }}</option>
                        @endforeach
                    </select>
                    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6" id="doctorFields" style="display:none">
                    <label class="form-label">Cédula profesional</label>
                    <input type="text" name="license_number" class="form-control" value="{{ old('license_number') }}">
                </div>
                <div class="col-md-6" id="specialtyField" style="display:none">
                    <label class="form-label">Especialidad</label>
                    <input type="text" name="specialty" class="form-control" value="{{ old('specialty') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Idioma</label>
                    <select name="locale" class="form-select">
                        <option value="es" @selected(old('locale','es')==='es')>Español</option>
                        <option value="en" @selected(old('locale')==='en')>English</option>
                    </select>
                </div>
            </div>
            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-primary px-4">{{ __('app.save') }}</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">{{ __('app.cancel') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelector('[name="role"]').addEventListener('change', function() {
    const isDoctor = this.value === 'doctor';
    document.getElementById('doctorFields').style.display = isDoctor ? '' : 'none';
    document.getElementById('specialtyField').style.display = isDoctor ? '' : 'none';
});
</script>
@endpush
