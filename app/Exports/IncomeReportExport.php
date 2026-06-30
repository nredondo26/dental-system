<?php

namespace App\Exports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class IncomeReportExport implements FromCollection, WithHeadings, WithMapping
{
    protected $clinicId;
    protected $from;
    protected $to;

    public function __construct(int $clinicId, ?string $from = null, ?string $to = null)
    {
        $this->clinicId = $clinicId;
        $this->from = $from;
        $this->to = $to;
    }

    public function collection()
    {
        return Payment::with(['patient', 'invoice'])
            ->where('clinic_id', $this->clinicId)
            ->when($this->from, fn($q) => $q->whereDate('payment_date', '>=', $this->from))
            ->when($this->to, fn($q) => $q->whereDate('payment_date', '<=', $this->to))
            ->orderBy('payment_date')
            ->get();
    }

    public function headings(): array
    {
        return ['Fecha', 'Paciente', 'Factura', 'Método', 'Referencia', 'Monto'];
    }

    public function map($payment): array
    {
        return [
            $payment->payment_date->format('d/m/Y'),
            $payment->patient?->full_name ?? '—',
            $payment->invoice?->invoice_number ?? '—',
            __('invoices.payment_method.' . $payment->method),
            $payment->reference ?? '—',
            $payment->amount,
        ];
    }
}
