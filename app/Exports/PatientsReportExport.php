<?php

namespace App\Exports;

use App\Models\Patient;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PatientsReportExport implements FromCollection, WithHeadings, WithMapping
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
        return Patient::where('clinic_id', $this->clinicId)
            ->when($this->from, fn($q) => $q->whereDate('created_at', '>=', $this->from))
            ->when($this->to, fn($q) => $q->whereDate('created_at', '<=', $this->to))
            ->orderBy('last_name')
            ->get();
    }

    public function headings(): array
    {
        return ['Código', 'Nombre', 'Email', 'Teléfono', 'Fecha registro'];
    }

    public function map($patient): array
    {
        return [
            $patient->code ?? '—',
            $patient->full_name,
            $patient->email ?? '—',
            $patient->phone ?? '—',
            $patient->created_at->format('d/m/Y'),
        ];
    }
}
