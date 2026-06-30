<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Historia Clínica</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: DejaVu Sans, sans-serif; font-size: 10pt; }
        body { color: #333; padding: 30px; }
        .header { border-bottom: 2px solid #0d6efd; padding-bottom: 15px; margin-bottom: 20px; }
        .clinic-name { font-size: 18pt; font-weight: bold; color: #0d6efd; }
        .patient-title { font-size: 16pt; font-weight: bold; margin-bottom: 10px; }
        .section { margin-bottom: 16px; }
        .section-title { font-weight: bold; color: #0d6efd; text-transform: uppercase; font-size: 9pt; border-bottom: 1px solid #dee2e6; padding-bottom: 4px; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        td { padding: 3px 6px; font-size: 9pt; }
        .label { color: #6c757d; width: 200px; }
        .value { font-weight: bold; }
        .row { display: flex; gap: 20px; }
        .col { flex: 1; }
        .badge-yes { color: #dc3545; font-weight: bold; }
        .badge-no { color: #198754; }
        .footer { position: fixed; bottom: 15px; left: 0; right: 0; text-align: center; color: #999; font-size: 7pt; }
    </style>
</head>
<body>
    <div class="header">
        <div class="clinic-name">{{ $clinic->name ?? config('app.name') }}</div>
        <div style="font-size:8pt;color:#6c757d">{{ $clinic->address ?? '' }} @if($clinic->phone) | Tel: {{ $clinic->phone }} @endif</div>
    </div>

    <div class="patient-title">{{ $patient->full_name }}</div>
    <table>
        <tr><td class="label">Expediente:</td><td class="value">{{ $patient->id }}</td></tr>
        <tr><td class="label">Fecha de nacimiento:</td><td class="value">{{ $patient->birth_date?->format('d/m/Y') ?? '—' }}</td></tr>
        <tr><td class="label">Teléfono:</td><td class="value">{{ $patient->phone ?? '—' }}</td></tr>
        <tr><td class="label">Email:</td><td class="value">{{ $patient->email ?? '—' }}</td></tr>
    </table>

    @if($record->exists)
    <div class="section">
        <div class="section-title">Antecedentes médicos</div>
        <table>
            <tr><td class="label">Alergias:</td><td>@if($record->has_allergies)<span class="badge-yes">Sí</span> — {{ $record->allergies_detail }}@else<span class="badge-no">No</span>@endif</td></tr>
            <tr><td class="label">Bajo tratamiento médico:</td><td>@if($record->under_medical_treatment)<span class="badge-yes">Sí</span> — {{ $record->medical_treatment_detail }}@else<span class="badge-no">No</span>@endif</td></tr>
            <tr><td class="label">Toma medicamentos:</td><td>@if($record->takes_medications)<span class="badge-yes">Sí</span> — {{ $record->medications_detail }}@else<span class="badge-no">No</span>@endif</td></tr>
        </table>

        <div class="section-title">Enfermedades</div>
        <table>
            <tr>
                <td class="label">Hipertensión:</td><td>@if($record->has_hypertension)<span class="badge-yes">Sí</span>@else<span class="badge-no">No</span>@endif</td>
                <td class="label">Diabetes:</td><td>@if($record->has_diabetes)<span class="badge-yes">Sí</span>@else<span class="badge-no">No</span>@endif</td>
            </tr>
            <tr>
                <td class="label">Cardiopatía:</td><td>@if($record->has_heart_disease)<span class="badge-yes">Sí</span>@else<span class="badge-no">No</span>@endif</td>
                <td class="label">Coagulopatía:</td><td>@if($record->has_coagulopathy)<span class="badge-yes">Sí</span>@else<span class="badge-no">No</span>@endif</td>
            </tr>
            <tr>
                <td class="label">Hepatitis:</td><td>@if($record->has_hepatitis)<span class="badge-yes">Sí</span>@else<span class="badge-no">No</span>@endif</td>
                <td class="label">VIH:</td><td>@if($record->has_hiv)<span class="badge-yes">Sí</span>@else<span class="badge-no">No</span>@endif</td>
            </tr>
            <tr>
                <td class="label">Embarazo:</td><td>@if($record->is_pregnant)<span class="badge-yes">Sí</span>@else<span class="badge-no">No</span>@endif</td>
                <td class="label">Fumador:</td><td>@if($record->is_smoker)<span class="badge-yes">Sí</span>@else<span class="badge-no">No</span>@endif</td>
            </tr>
            <tr>
                <td class="label">Alcohólico:</td><td colspan="3">@if($record->is_alcoholic)<span class="badge-yes">Sí</span>@else<span class="badge-no">No</span>@endif</td>
            </tr>
        </table>
        @if($record->other_conditions)
        <p><strong>Otras condiciones:</strong> {{ $record->other_conditions }}</p>
        @endif
    </div>

    <div class="section">
        <div class="section-title">Antecedentes dentales</div>
        <table>
            <tr><td class="label">Cirugía dental previa:</td><td>@if($record->had_dental_surgery)<span class="badge-yes">Sí</span>@else<span class="badge-no">No</span>@endif</td></tr>
            <tr><td class="label">Ortodoncia previa:</td><td>@if($record->had_orthodontics)<span class="badge-yes">Sí</span>@else<span class="badge-no">No</span>@endif</td></tr>
            <tr><td class="label">Bruxismo:</td><td>@if($record->grinds_teeth)<span class="badge-yes">Sí</span>@else<span class="badge-no">No</span>@endif</td></tr>
        </table>
        @if($record->dental_history)
        <p><strong>Historial dental:</strong> {{ $record->dental_history }}</p>
        @endif
    </div>

    <div class="section">
        <div class="section-title">Exploración clínica</div>
        <table>
            <tr><td class="label" style="vertical-align:top">Motivo principal:</td><td>{{ $record->chief_complaint ?? '—' }}</td></tr>
            <tr><td class="label" style="vertical-align:top">Exploración extraoral:</td><td>{{ $record->extraoral_exam ?? '—' }}</td></tr>
            <tr><td class="label" style="vertical-align:top">Exploración intraoral:</td><td>{{ $record->intraoral_exam ?? '—' }}</td></tr>
            <tr><td class="label">Encías:</td><td>{{ $record->gum_condition ?? '—' }}</td></tr>
            <tr><td class="label">Lengua:</td><td>{{ $record->tongue_condition ?? '—' }}</td></tr>
        </table>
    </div>
    @else
    <p style="text-align:center;color:#999;margin-top:40px;">No hay historia clínica registrada para este paciente.</p>
    @endif

    <div class="footer">
        {{ $clinic->name ?? config('app.name') }} — Historia Clínica — Generado el {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
