<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Valoración de Inventario</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: DejaVu Sans, sans-serif; font-size: 9pt; }
        body { color: #333; padding: 25px; }
        h1 { font-size: 16pt; margin-bottom: 4px; }
        .subtitle { color: #6c757d; font-size: 8pt; margin-bottom: 20px; }
        .stats { display: flex; gap: 20px; margin-bottom: 20px; }
        .stat-box { flex: 1; padding: 10px; background: #f8f9fa; border-radius: 4px; text-align: center; }
        .stat-box .num { font-size: 14pt; font-weight: bold; }
        .stat-box .lbl { font-size: 7pt; color: #6c757d; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th { background: #f8f9fa; text-align: left; padding: 6px; font-size: 7pt; text-transform: uppercase; color: #6c757d; border-bottom: 2px solid #dee2e6; }
        td { padding: 5px 6px; border-bottom: 1px solid #f0f0f0; }
        .text-end { text-align: right; }
        .fw-bold { font-weight: bold; }
        .low-stock { background: #fff3cd; }
        .total-row td { border-top: 2px solid #333; font-weight: bold; }
        .footer { position: fixed; bottom: 15px; left: 0; right: 0; text-align: center; color: #999; font-size: 7pt; }
    </style>
</head>
<body>
    <h1>Valoración de Inventario</h1>
    <div class="subtitle">Generado el {{ now()->format('d/m/Y H:i') }}</div>

    <div class="stats">
        <div class="stat-box"><div class="num">{{ $itemCount }}</div><div class="lbl">Artículos</div></div>
        <div class="stat-box"><div class="num">{{ number_format($totalStock) }}</div><div class="lbl">Stock total</div></div>
        <div class="stat-box"><div class="num">{{ currency_format($totalValue) }}</div><div class="lbl">Valor total</div></div>
        <div class="stat-box"><div class="num">{{ $lowStockCount }}</div><div class="lbl">Stock bajo</div></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Artículo</th>
                <th>Categoría</th>
                <th class="text-end">Stock</th>
                <th class="text-end">Costo unit.</th>
                <th class="text-end">Valor total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
            <tr @class(['low-stock' => $item->isLowStock()])>
                <td>{{ $item->name }}</td>
                <td>{{ $item->category ?? '—' }}</td>
                <td class="text-end">{{ $item->stock }}</td>
                <td class="text-end">{{ currency_format($item->unit_cost) }}</td>
                <td class="text-end fw-bold">{{ currency_format($item->total_value) }}</td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;color:#999;padding:20px;">Sin artículos en inventario.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="total-row">
                <td colspan="2">Total</td>
                <td class="text-end">{{ number_format($totalStock) }}</td>
                <td></td>
                <td class="text-end">{{ currency_format($totalValue) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        {{ config('app.name') }} — Reporte de Valoración de Inventario
    </div>
</body>
</html>
