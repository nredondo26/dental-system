@php $c = $clinic ?? null; @endphp
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label fw-semibold">Nombre *</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $c?->name) }}" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">RFC</label>
        <input type="text" name="rfc" class="form-control" value="{{ old('rfc', $c?->rfc) }}" maxlength="20">
    </div>
    <div class="col-md-6">
        <label class="form-label">Correo</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $c?->email) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Teléfono</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $c?->phone) }}">
    </div>
    <div class="col-12">
        <label class="form-label">Dirección</label>
        <textarea name="address" class="form-control" rows="2">{{ old('address', $c?->address) }}</textarea>
    </div>
    <div class="col-md-3">
        <label class="form-label">Color primario</label>
        <input type="color" name="primary_color" class="form-control form-control-color"
               value="{{ old('primary_color', $c?->primary_color ?? '#0d6efd') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Color secundario</label>
        <input type="color" name="secondary_color" class="form-control form-control-color"
               value="{{ old('secondary_color', $c?->secondary_color ?? '#6c757d') }}">
    </div>
    <div class="col-md-3">
        <label class="form-label">Moneda</label>
        <select name="currency" class="form-select">
            @foreach(['MXN' => 'MXN — Peso mexicano', 'USD' => 'USD — Dólar estadounidense', 'EUR' => 'EUR — Euro', 'COP' => 'COP — Peso colombiano', 'GBP' => 'GBP — Libra esterlina', 'BRL' => 'BRL — Real brasileño', 'ARS' => 'ARS — Peso argentino', 'PEN' => 'PEN — Sol peruano', 'CLP' => 'CLP — Peso chileno'] as $code => $label)
            <option value="{{ $code }}" @selected(old('currency', $c?->currency ?? 'MXN') === $code)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Idioma</label>
        <select name="locale" class="form-select">
            <option value="es" @selected(old('locale', $c?->locale ?? 'es') === 'es')>Español</option>
            <option value="en" @selected(old('locale', $c?->locale) === 'en')>English</option>
        </select>
    </div>
    @if($c)
    <div class="col-md-6">
        <label class="form-label">Logo</label>
        <input type="file" name="logo" class="form-control" accept="image/jpeg,image/png,image/svg+xml,image/webp">
        @if($c->logo)
        <div class="mt-1">
            <img src="{{ asset('storage/' . $c->logo) }}" height="48" class="rounded border">
        </div>
        @endif
    </div>
    <div class="col-md-3">
        <label class="form-label">Estado</label>
        <div class="form-check form-switch mt-2">
            <input class="form-check-input" type="checkbox" name="active" value="1" @checked($c->active) role="switch">
            <label class="form-check-label">{{ __('app.active') }}</label>
        </div>
    </div>
    @endif
</div>
