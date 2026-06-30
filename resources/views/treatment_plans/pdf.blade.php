<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Plan de Tratamiento</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: DejaVu Sans, sans-serif; font-size: 10pt; }
        body { color: #333; padding: 30px; }
        .header { border-bottom: 2px solid #0d6efd; padding-bottom: 15px; margin-bottom: 20px; }
        .clinic-name { font-size: 18pt; font-weight: bold; color: #0d6efd; }
        .title { font-size: 16pt; font-weight: bold; margin-bottom: 4px; }
        .subtitle { color: #6c757d; font-size: 9pt; margin-bottom: 20px; }
        .section { margin-bottom: 16px; }
        .section-title { font-weight: bold; color: #0d6efd; text-transform: uppercase; font-size: 9pt; border-bottom: 1px solid #dee2e6; padding-bottom: 4px; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; text-align: left; padding: 6px 8px; font-size: 8pt; text-transform: uppercase; color: #6c757d; }
        td { padding: 6px 8px; border-bottom: 1px solid #f0f0f0; font-size: 9pt; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .label { color: #6c757d; width: 140px; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 8pt; font-weight: bold; }
        .badge-draft { background: #cfe2ff; color: #084298; }
        .badge-active { background: #d1e7dd; color: #0f5132; }
        .badge-completed { background: #d1e7dd; color: #0f5132; }
        .badge-cancelled { background: #f8d7da; color: #842029; }
        .total-box { text-align: right; margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 4px; }
        .total-box .amount { font-size: 18pt; font-weight: bold; color: #0d6efd; }
        .footer { position: fixed; bottom: 15px; left: 0; right: 0; text-align: center; color: #999; font-size: 7pt; }
    </style>
</head>
<body>
    <div class="header">
        <div class="clinic-name">{{ $clinic->name ?? config('app.name') }}</div>
        <div style="font-size:8pt;color:#6c757d">{{ $clinic->address ?? '' }} @if($clinic->phone) | Tel: {{ $clinic->phone }} @endif</div>
    </div>

    <div class="title">{{ $treatmentPlan->title }}</div>
    <div class="subtitle">
        Paciente: <strong>{{ $patient->full_name }}</strong> |
        Doctor: <strong>{{ $treatmentPlan->doctor->name }}</strong> |
        Estado: <span class="badge badge-{{ $treatmentPlan->status }}">{{ __("treatment_plans.status.{$treatmentPlan->status}") }}</span>
    </div>

    @if($treatmentPlan->description)
    <div class="section">
        <div class="section-title">Descripción</div>
        <p>{{ $treatmentPlan->description }}</p>
    </div>
    @endif

    <div class="section">
        <div class="section-title">Tratamientos incluidos</div>
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Diente</th>
                    <th class="text-end">Precio</th>
                    <th class="text-end">Descuento</th>
                    <th class="text-end">Total</th>
                    <th class="text-center">Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($treatmentPlan->treatments as $t)
                <tr>
                    <td>{{ $t->name }}</td>
                    <td>{{ $t->tooth_number ?? '—' }}</td>
                    <td class="text-end">{{ currency_format($t->price) }}</td>
                    <td class="text-end">{{ currency_format($t->discount) }}</td>
                    <td class="text-end fw-bold">{{ currency_format($t->total) }}</td>
                    <td class="text-center">{{ $t->status }}</td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;color:#999;padding:20px;">No hay tratamientos asociados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="total-box">
        <div style="font-size:9pt;color:#6c757d;">Total del plan</div>
        <div class="amount">{{ currency_format($treatmentPlan->total) }}</div>
    </div>

    <div class="footer">
        {{ $clinic->name ?? config('app.name') }} — Plan de Tratamiento — Generado el {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
