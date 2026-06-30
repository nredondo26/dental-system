@extends('layouts.app')

@section('title', __('invoices.title') . ' ' . $invoice->invoice_number)
@section('page-title', __('invoices.title') . ' — ' . $invoice->invoice_number)

@section('page-actions')
    <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary btn-sm me-2">
        <i class="bi bi-arrow-left me-1"></i>{{ __('app.back') }}
    </a>
    <a href="{{ route('invoices.pdf', $invoice) }}" class="btn btn-outline-primary btn-sm" target="_blank">
        <i class="bi bi-file-pdf me-1"></i>{{ __('invoices.download_pdf') }}
    </a>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between mb-4">
                    <div>
                        <h4 class="fw-bold mb-1">{{ $invoice->invoice_number }}</h4>
                        <div class="text-muted small">Emitida: {{ $invoice->issue_date->format('d/m/Y') }}</div>
                        @if($invoice->due_date)
                        <div class="text-muted small">Vencimiento: {{ $invoice->due_date->format('d/m/Y') }}</div>
                        @endif
                    </div>
                    <div>
                        @php $color = match($invoice->status) { 'paid'=>'success','partial'=>'warning','cancelled'=>'secondary','overdue'=>'danger',default=>'primary' }; @endphp
                        <span class="badge bg-{{ $color }} fs-6">{{ __('invoices.status.' . $invoice->status) }}</span>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="fw-semibold mb-1">Paciente</div>
                    <div>{{ $invoice->patient->full_name }}</div>
                    <div class="text-muted small">{{ $invoice->patient->email }} · {{ $invoice->patient->phone }}</div>
                    @if($invoice->patient->document_type && $invoice->patient->document_number)
                    <div class="text-muted small">{{ $invoice->patient->document_type }}: {{ $invoice->patient->document_number }}{{ $invoice->patient->dv ? '-' . $invoice->patient->dv : '' }}</div>
                    @endif
                </div>

                <table class="table table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('invoices.description') }}</th>
                            <th class="text-center">{{ __('invoices.qty') }}</th>
                            <th class="text-end">{{ __('invoices.unit_price') }}</th>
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
                    <tfoot>
                        <tr><td colspan="3" class="text-end text-muted">{{ __('invoices.subtotal') }}</td><td class="text-end">{{ currency_format($invoice->subtotal) }}</td></tr>
                        @if($invoice->tax_rate)
                        <tr><td colspan="3" class="text-end text-muted">{{ __('invoices.tax') }} ({{ $invoice->tax_rate }}%)</td><td class="text-end">{{ currency_format($invoice->tax_amount) }}</td></tr>
                        @endif
                        @if($invoice->discount)
                        <tr><td colspan="3" class="text-end text-muted">{{ __('invoices.discount') }}</td><td class="text-end text-danger">-{{ currency_format($invoice->discount) }}</td></tr>
                        @endif
                        <tr class="fw-bold"><td colspan="3" class="text-end">{{ __('invoices.total') }}</td><td class="text-end fs-5">{{ currency_format($invoice->total) }}</td></tr>
                    </tfoot>
                </table>

                @if($invoice->resolution)
                <div class="text-muted small mt-2">
                    <strong>Resolución DIAN:</strong> {{ $invoice->resolution->resolution_number ?? 'N/A' }} |
                    <strong>Prefijo:</strong> {{ $invoice->resolution->prefix }} |
                    <strong>Rango:</strong> {{ $invoice->resolution->start_number }} - {{ $invoice->resolution->end_number }}
                </div>
                @endif

                @if($invoice->notes)
                <p class="text-muted small mt-2 mb-0">{{ $invoice->notes }}</p>
                @endif
            </div>
        </div>

        {{-- Historial de pagos --}}
        @if($invoice->payments->count())
        <div class="card">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold">Pagos registrados</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Fecha</th><th>Método</th><th>Referencia</th><th class="text-end">Monto</th></tr></thead>
                    <tbody>
                        @foreach($invoice->payments as $pay)
                        <tr>
                            <td>{{ $pay->payment_date->format('d/m/Y') }}</td>
                            <td>{{ __('invoices.payment_method.' . $pay->method) }}</td>
                            <td>{{ $pay->reference ?? '—' }}</td>
                            <td class="text-end">{{ currency_format($pay->amount) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="fw-bold">
                            <td colspan="3" class="text-end">Saldo</td>
                            <td class="text-end">{{ currency_format($invoice->total - ($invoice->paid_amount ?? 0)) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        @endif
    </div>

    @can('payments.create')
    @if($invoice->status !== 'paid' && $invoice->status !== 'cancelled')
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white border-0 pt-3 pb-0">
                <h6 class="fw-bold">{{ __('invoices.register_payment') }}</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('invoices.pay', $invoice) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Monto *</label>
                        <input type="number" name="amount" class="form-control" min="0.01" step="0.01"
                               value="{{ $invoice->total - ($invoice->paid_amount ?? 0) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Método *</label>
                        <select name="method" class="form-select" required>
                            @foreach(['cash','card','transfer','check','insurance','other'] as $m)
                                <option value="{{ $m }}">{{ __('invoices.payment_method.' . $m) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Referencia</label>
                        <input type="text" name="reference" class="form-control" maxlength="100">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fecha *</label>
                        <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <button class="btn btn-success w-100">
                        <i class="bi bi-cash-coin me-1"></i>Registrar
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endif
    @endcan
</div>
@endsection
