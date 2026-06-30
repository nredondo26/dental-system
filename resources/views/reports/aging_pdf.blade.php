<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Antigüedad de Saldos</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: DejaVu Sans, sans-serif; font-size: 9pt; }
        body { color: #333; padding: 25px; }
        h1 { font-size: 16pt; margin-bottom: 4px; }
        .subtitle { color: #6c757d; font-size: 8pt; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background: #f8f9fa; text-align: left; padding: 6px; font-size: 7pt; text-transform: uppercase; color: #6c757d; border-bottom: 2px solid #dee2e6; }
        td { padding: 5px 6px; border-bottom: 1px solid #f0f0f0; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .fw-bold { font-weight: bold; }
        .bucket-header { background: #e9ecef; font-weight: bold; }
        .bucket-header td { padding: 6px; border-bottom: 2px solid #adb5bd; }
        .total-row td { border-top: 2px solid #333; font-weight: bold; }
        .footer { position: fixed; bottom: 15px; left: 0; right: 0; text-align: center; color: #999; font-size: 7pt; }
    </style>
</head>
<body>
    <h1>Antigüedad de Saldos</h1>
    <div class="subtitle">Generado el {{ now()->format('d/m/Y H:i') }}</div>

    @php $bucketLabels = ['0_30' => '0-30 días', '31_60' => '31-60 días', '61_90' => '61-90 días', '90_plus' => '90+ días']; @endphp

    @foreach($buckets as $key => $items)
    <table>
        <tr class="bucket-header"><td colspan="5">{{ $bucketLabels[$key] ?? $key }} ({{ $items->count() }} facturas — {{ currency_format($items->sum('balance')) }})</td></tr>
        <tr>
            <th>Factura</th>
            <th>Paciente</th>
            <th class="text-end">Total</th>
            <th class="text-end">Pagado</th>
            <th class="text-end">Saldo</th>
        </tr>
        @forelse($items as $inv)
        <tr>
            <td>{{ $inv->invoice_number }}</td>
            <td>{{ $inv->patient->full_name }}</td>
            <td class="text-end">{{ currency_format($inv->total) }}</td>
            <td class="text-end">{{ currency_format($inv->payments->sum('amount')) }}</td>
            <td class="text-end fw-bold">{{ currency_format($inv->balance) }}</td>
        </tr>
        @empty
        <tr><td colspan="5" style="text-align:center;color:#999;padding:10px;">Sin facturas en este rango.</td></tr>
        @endforelse
    </table>
    @endforeach

    <table>
        <tr class="total-row">
            <td colspan="4">Total general</td>
            <td class="text-end">{{ currency_format($totals['all']['balance']) }}</td>
        </tr>
    </table>

    <div class="footer">
        {{ config('app.name') }} — Reporte de Antigüedad de Saldos
    </div>
</body>
</html>
