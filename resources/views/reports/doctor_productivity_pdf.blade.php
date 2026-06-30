<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Productividad por Doctor</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: DejaVu Sans, sans-serif; font-size: 9pt; }
        body { color: #333; padding: 25px; }
        h1 { font-size: 16pt; margin-bottom: 4px; }
        .subtitle { color: #6c757d; font-size: 8pt; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; text-align: left; padding: 6px; font-size: 7pt; text-transform: uppercase; color: #6c757d; border-bottom: 2px solid #dee2e6; }
        td { padding: 5px 6px; border-bottom: 1px solid #f0f0f0; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
        .total-row td { border-top: 2px solid #333; font-weight: bold; }
        .footer { position: fixed; bottom: 15px; left: 0; right: 0; text-align: center; color: #999; font-size: 7pt; }
    </style>
</head>
<body>
    <h1>Productividad por Doctor</h1>
    <div class="subtitle">Del {{ \Carbon\Carbon::parse($from)->format('d/m/Y') }} al {{ \Carbon\Carbon::parse($to)->format('d/m/Y') }} — Generado el {{ now()->format('d/m/Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>Doctor</th>
                <th class="text-end">Tratamientos</th>
                <th class="text-end">Citas</th>
                <th class="text-end">Ingresos</th>
            </tr>
        </thead>
        <tbody>
            @forelse($productivity as $p)
            <tr>
                <td><strong>{{ $p['doctor']->name }}</strong></td>
                <td class="text-end">{{ $p['treatments'] }}</td>
                <td class="text-end">{{ $p['appointments'] }}</td>
                <td class="text-end fw-bold">{{ currency_format($p['revenue']) }}</td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align:center;color:#999;padding:20px;">Sin datos en el período.</td></tr>
            @endforelse
        </tbody>
        @if(count($productivity))
        <tfoot>
            <tr class="total-row">
                <td>Total</td>
                <td class="text-end">{{ collect($productivity)->sum('treatments') }}</td>
                <td class="text-end">{{ collect($productivity)->sum('appointments') }}</td>
                <td class="text-end">{{ currency_format(collect($productivity)->sum('revenue')) }}</td>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        {{ config('app.name') }} — Reporte de Productividad por Doctor
    </div>
</body>
</html>
