@extends('layouts.app')

@section('title', 'Configuración — ' . $clinic->name)
@section('page-title', 'Configuración — ' . $clinic->name)

@section('page-actions')
    <a href="{{ route('admin.clinics.edit', $clinic) }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>{{ __('app.back') }}
    </a>
@endsection

@section('content')
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-body p-4">
                <h5 class="card-title mb-3">Operación</h5>
                <form method="POST" action="{{ route('admin.clinics.settings.update', $clinic) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Hora inicio consulta</label>
                            <input type="time" name="working_hours_start" class="form-control"
                                   value="{{ $clinic->getSetting('working_hours_start', '08:00') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hora fin consulta</label>
                            <input type="time" name="working_hours_end" class="form-control"
                                   value="{{ $clinic->getSetting('working_hours_end', '19:00') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Duración cita (min)</label>
                            <input type="number" name="appointment_duration" class="form-control" min="15" step="5"
                                   value="{{ $clinic->getSetting('appointment_duration', 30) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nombre impuesto</label>
                            <input type="text" name="tax_name" class="form-control"
                                   value="{{ $clinic->getSetting('tax_name', 'IVA') }}" maxlength="20">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tasa impuesto (%)</label>
                            <input type="number" name="tax_rate" class="form-control" min="0" max="100" step="0.1"
                                   value="{{ $clinic->getSetting('tax_rate', 16) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Pie de factura</label>
                            <textarea name="invoice_footer" class="form-control" rows="2">{{ $clinic->getSetting('invoice_footer') }}</textarea>
                        </div>
                    </div>
                    <button class="btn btn-primary mt-4 px-4">{{ __('app.save') }}</button>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body p-4">
                <h5 class="card-title mb-3">Datos fiscales Colombia</h5>
                <form method="POST" action="{{ route('admin.clinics.settings.update', $clinic) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Tipo documento</label>
                            <select name="document_type" class="form-select">
                                <option value="NIT" @selected(($clinic->document_type ?? 'NIT') === 'NIT')>NIT</option>
                                <option value="CC" @selected(($clinic->document_type ?? '') === 'CC')>CC</option>
                                <option value="CE" @selected(($clinic->document_type ?? '') === 'CE')>CE</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Número documento</label>
                            <input type="text" name="document_number" class="form-control"
                                   value="{{ $clinic->document_number }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">DV</label>
                            <input type="text" name="dv" class="form-control" maxlength="5"
                                   value="{{ $clinic->dv }}" title="Dígito de verificación para NIT">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Régimen</label>
                            <select name="regime" class="form-select">
                                <option value="simplificado" @selected(($clinic->regime ?? 'simplificado') === 'simplificado')>Simplificado</option>
                                <option value="comun" @selected(($clinic->regime ?? '') === 'comun')>Común</option>
                                <option value="no_responsable" @selected(($clinic->regime ?? '') === 'no_responsable')>No responsable</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Actividad económica (CIIU)</label>
                            <input type="text" name="economic_activity_code" class="form-control" maxlength="10"
                                   value="{{ $clinic->economic_activity_code }}" placeholder="Ej: 8622">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Código municipio</label>
                            <input type="text" name="municipality_code" class="form-control" maxlength="10"
                                   value="{{ $clinic->municipality_code }}" placeholder="Ej: 11001 (Bogotá)">
                        </div>
                    </div>
                    <button class="btn btn-primary mt-4 px-4">{{ __('app.save') }}</button>
                </form>
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body p-4">
                <h5 class="card-title mb-3">Resolución DIAN</h5>
                <p class="text-muted small mb-3">
                    Datos de la resolución de numeración de facturación asignada por la DIAN.
                    Usada para generar facturas con numeración oficial.
                </p>
                <form method="POST" action="{{ route('admin.clinics.settings.update', $clinic) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Número resolución</label>
                            <input type="text" name="resolution_number" class="form-control" maxlength="20"
                                   value="{{ $clinic->getSetting('resolution_number') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha resolución</label>
                            <input type="date" name="resolution_date" class="form-control"
                                   value="{{ $clinic->getSetting('resolution_date') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Prefijo factura</label>
                            <input type="text" name="resolution_prefix" class="form-control" maxlength="10"
                                   value="{{ $clinic->getSetting('resolution_prefix') }}" placeholder="Ej: FDE1">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Desde número</label>
                            <input type="number" name="resolution_from" class="form-control" min="1"
                                   value="{{ $clinic->getSetting('resolution_from') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Hasta número</label>
                            <input type="number" name="resolution_to" class="form-control" min="1"
                                   value="{{ $clinic->getSetting('resolution_to') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Inicio vigencia</label>
                            <input type="date" name="resolution_from_date" class="form-control"
                                   value="{{ $clinic->getSetting('resolution_from_date') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fin vigencia</label>
                            <input type="date" name="resolution_to_date" class="form-control"
                                   value="{{ $clinic->getSetting('resolution_to_date') }}">
                        </div>
                    </div>
                    <button class="btn btn-primary mt-4 px-4">{{ __('app.save') }}</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card">
            <div class="card-body p-4">
                <h5 class="card-title mb-3">Configuración de correo saliente</h5>
                <p class="text-muted small mb-3">
                    Cada clínica puede configurar su propio servidor SMTP para que los correos
                    (notificaciones de citas, recordatorios) se envíen desde su propia dirección.
                    Si se deja vacío, se usará la configuración general del sistema.
                </p>
                <form method="POST" action="{{ route('admin.clinics.settings.update', $clinic) }}">
                    @csrf @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Driver</label>
                            <select name="mail_driver" class="form-select">
                                <option value="smtp" @selected(($clinic->mail_settings['driver'] ?? '') === 'smtp')>SMTP</option>
                                <option value="sendmail" @selected(($clinic->mail_settings['driver'] ?? '') === 'sendmail')>Sendmail</option>
                                <option value="log" @selected(($clinic->mail_settings['driver'] ?? '') === 'log')>Log (pruebas)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Cifrado</label>
                            <select name="mail_encryption" class="form-select">
                                <option value="tls" @selected(($clinic->mail_settings['encryption'] ?? 'tls') === 'tls')>TLS</option>
                                <option value="ssl" @selected(($clinic->mail_settings['encryption'] ?? '') === 'ssl')>SSL</option>
                                <option value="" @selected(($clinic->mail_settings['encryption'] ?? '') === '')>Ninguno</option>
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Host SMTP</label>
                            <input type="text" name="mail_host" class="form-control"
                                   value="{{ $clinic->mail_settings['host'] ?? '' }}" placeholder="smtp.gmail.com">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Puerto</label>
                            <input type="number" name="mail_port" class="form-control" min="1" max="65535"
                                   value="{{ $clinic->mail_settings['port'] ?? 587 }}" placeholder="587">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Usuario</label>
                            <input type="text" name="mail_username" class="form-control"
                                   value="{{ $clinic->mail_settings['username'] ?? '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="mail_password" class="form-control"
                                   value="{{ $clinic->mail_settings['password'] ?? '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Correo remitente</label>
                            <input type="email" name="mail_from_address" class="form-control"
                                   value="{{ $clinic->mail_settings['from_address'] ?? $clinic->email }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nombre remitente</label>
                            <input type="text" name="mail_from_name" class="form-control"
                                   value="{{ $clinic->mail_settings['from_name'] ?? $clinic->name }}">
                        </div>
                    </div>
                    <button class="btn btn-primary mt-4 px-4">{{ __('app.save') }}</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
