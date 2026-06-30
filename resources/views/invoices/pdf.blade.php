<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        body { color: #333; padding: 30px; }
        .header { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .clinic-name { font-size: 20px; font-weight: bold; color: #0d6efd; }
        .invoice-title { font-size: 24px; font-weight: bold; color: #333; text-align: right; }
        .badge { display: inline-block; padding: 3px 10px; border-radius: 12px; font-size: 10px; font-weight: bold; text-transform: uppercase; }
        .badge-draft { background: #cfe2ff; color: #084298; }
        .badge-paid  { background: #d1e7dd; color: #0f5132; }
        .badge-partial { background: #fff3cd; color: #856404; }
        .section { margin-bottom: 20px; }
        .section-title { font-weight: bold; color: #6c757d; text-transform: uppercase; font-size: 10px; margin-bottom: 6px; border-bottom: 1px solid #dee2e6; padding-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; text-align: left; padding: 8px; font-size: 10px; text-transform: uppercase; color: #6c757d; }
        td { padding: 8px; border-bottom: 1px solid #f0f0f0; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .totals td { border: none; padding: 4px 8px; }
        .totals .grand-total td { font-weight: bold; font-size: 14px; border-top: 2px solid #333; }
        .footer { margin-top: 40px; text-align: center; color: #6c757d; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <div class="clinic-name">{{ $clinic->name }}</div>
            @if($clinic->address)<div>{{ $clinic->address }}</div>@endif
            @if($clinic->phone)<div>Tel: {{ $clinic->phone }}</div>@endif
            @if($clinic->email)<div>{{ $clinic->email }}</div>@endif
            @if($clinic->document_number)
                <div>{{ $clinic->document_type ?? 'NIT' }}: {{ $clinic->document_number }}{{ $clinic->dv ? '-' . $clinic->dv : '' }}</div>
            @elseif($clinic->rfc)
                <div>RFC: {{ $clinic->rfc }}</div>
            @endif
            @if($clinic->economic_activity_code)<div>CIIU: {{ $clinic->economic_activity_code }}</div>@endif
        </div>
        <div style="text-align:right">
            <div class="invoice-title">FACTURA DE VENTA</div>
            <div style="color:#6c757d">{{ $invoice->invoice_number }}</div>
            @if($invoice->resolution && $invoice->resolution->resolution_number)
            <div style="color:#6c757d; font-size:9px;">
                Res. DIAN {{ $invoice->resolution->resolution_number }}
                @if($invoice->resolution->resolution_date)
                del {{ $invoice->resolution->resolution_date->format('d/m/Y') }}
                @endif
            </div>
            <div style="color:#6c757d; font-size:9px;">
                Prefijo {{ $invoice->resolution->prefix }} · Rango {{ $invoice->resolution->start_number }} - {{ $invoice->resolution->end_number }}
            </div>
            @endif
            <br>
            <span class="badge badge-{{ $invoice->status === 'paid' ? 'paid' : ($invoice->status === 'partial' ? 'partial' : 'draft') }}">
                {{ strtoupper($invoice->status) }}
            </span>
        </div>
    </div>

    <div class="section">
        <div class="section-title">Adquiriente</div>
        <strong>{{ $invoice->patient->full_name }}</strong><br>
        @if($invoice->patient->document_type && $invoice->patient->document_number)
            {{ $invoice->patient->document_type }}: {{ $invoice->patient->document_number }}{{ $invoice->patient->dv ? '-' . $invoice->patient->dv : '' }}<br>
        @endif
        @if($invoice->patient->email) {{ $invoice->patient->email }}<br> @endif
        @if($invoice->patient->phone) Tel: {{ $invoice->patient->phone }}<br> @endif
        @if($invoice->patient->address) {{ $invoice->patient->address }} @endif
    </div>

    <div class="section">
        <table>
            <tr>
                <td><strong>Fecha emisión:</strong> {{ $invoice->issue_date->format('d/m/Y') }}</td>
                @if($invoice->due_date)<td><strong>Vencimiento:</strong> {{ $invoice->due_date->format('d/m/Y') }}</td>@endif
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Conceptos</div>
        <table>
            <thead>
                <tr>
                    <th>Descripción</th>
                    <th class="text-center">Cant.</th>
                    <th class="text-end">P. Unit.</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->items as $item)
                <tr>
                    <td>{{ $item->description }}</td>
                    <td class="text-center">{{ $item->quantity }}</td>
                    <td class="text-end">{{ currency_format($item->unit_price) }}</td>
                    <td class="text-end">{{ currency_format($item->total) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="display:flex; justify-content:flex-end">
        <table style="width:260px" class="totals">
            <tr><td>Subtotal</td><td class="text-end">{{ currency_format($invoice->subtotal) }}</td></tr>
            @if($invoice->tax_rate)
            <tr><td>IVA ({{ $invoice->tax_rate }}%)</td><td class="text-end">{{ currency_format($invoice->tax_amount) }}</td></tr>
            @endif
            @if($invoice->discount)
            <tr><td>Descuento</td><td class="text-end">-{{ currency_format($invoice->discount) }}</td></tr>
            @endif
            <tr class="grand-total"><td><strong>TOTAL</strong></td><td class="text-end"><strong>{{ currency_format($invoice->total) }}</strong></td></tr>
            <tr><td>Pagado</td><td class="text-end">{{ currency_format($invoice->paid_amount ?? 0) }}</td></tr>
            <tr><td><strong>Saldo</strong></td><td class="text-end"><strong>{{ currency_format($invoice->total - ($invoice->paid_amount ?? 0)) }}</strong></td></tr>
        </table>
    </div>

    @if($invoice->notes)
    <div class="section" style="margin-top:20px">
        <div class="section-title">Notas</div>
        <p>{{ $invoice->notes }}</p>
    </div>
    @endif

    <div style="margin-top:30px; text-align:center;">
        <div style="width:80px; height:80px; border:1px dashed #ccc; margin:0 auto; display:flex; align-items:center; justify-content:center; color:#999; font-size:8px;">
            QR CUFE
        </div>
        @if($invoice->electronicInvoice?->cufe)
        <div style="font-size:8px; color:#6c757d; word-break:break-all; margin-top:4px;">
            CUFE: {{ $invoice->electronicInvoice->cufe }}
        </div>
        @endif
    </div>

    <div class="footer" style="margin-top:20px;">
        {{ $clinic->name }} &mdash; {{ $invoice->invoice_number }} &mdash; Generado el {{ now()->format('d/m/Y H:i') }}
        @if($clinic->getSetting('invoice_footer'))
        <br>{{ $clinic->getSetting('invoice_footer') }}
        @endif
    </div>
</body>
</html>
