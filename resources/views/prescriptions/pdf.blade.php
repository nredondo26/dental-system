<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ __('prescriptions.show') }}</title>
    <style>
        * { font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; }
        body { padding: 2rem; }
        h1 { font-size: 16pt; margin-bottom: .25rem; }
        .header { border-bottom: 2px solid #333; padding-bottom: 1rem; margin-bottom: 1.5rem; }
        .clinic-name { font-size: 14pt; font-weight: bold; }
        .clinic-info { color: #666; font-size: 8pt; }
        .patient-info { margin-bottom: 1.5rem; }
        .patient-info table { width: 100%; }
        .patient-info td { padding: 2px 0; font-size: 9pt; }
        .label { color: #666; }
        table.items { width: 100%; border-collapse: collapse; margin: 1rem 0; }
        table.items th { background: #f3f4f6; padding: 6px 8px; text-align: left; font-size: 8pt; text-transform: uppercase; }
        table.items td { padding: 6px 8px; border-bottom: 1px solid #e5e7eb; font-size: 9pt; }
        .notes { margin-top: 1rem; padding: .75rem; background: #f9fafb; border-left: 3px solid #3b82f6; font-size: 8pt; }
        .footer { position: fixed; bottom: 1rem; left: 0; right: 0; text-align: center; color: #999; font-size: 7pt; }
    </style>
</head>
<body>
    <div class="header">
        <div class="clinic-name">{{ $clinic->name ?? config('app.name') }}</div>
        <div class="clinic-info">
            {{ $clinic->address ?? '' }}<br>
            {{ $clinic->phone ?? '' }} &bull; {{ $clinic->email ?? '' }}
        </div>
    </div>

    <h1>{{ __('prescriptions.show') }}</h1>

    <div class="patient-info">
        <table>
            <tr><td class="label">{{ __('patients.patient') }}:</td><td><strong>{{ $prescription->patient->full_name }}</strong></td></tr>
            <tr><td class="label">{{ __('appointments.doctor') }}:</td><td>{{ $prescription->doctor->name }}</td></tr>
            <tr><td class="label">{{ __('prescriptions.prescribed_at') }}:</td><td>{{ $prescription->prescribed_at->format('d/m/Y') }}</td></tr>
        </table>
    </div>

    @if($prescription->diagnosis)
    <p><strong>{{ __('prescriptions.diagnosis') }}:</strong> {{ $prescription->diagnosis }}</p>
    @endif

    <table class="items">
        <thead>
            <tr>
                <th>{{ __('prescriptions.medication') }}</th>
                <th>{{ __('prescriptions.dosage') }}</th>
                <th>{{ __('prescriptions.frequency') }}</th>
                <th>{{ __('prescriptions.duration') }}</th>
                <th>{{ __('prescriptions.instructions') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($prescription->items as $item)
            <tr>
                <td><strong>{{ $item->medication }}</strong></td>
                <td>{{ $item->dosage }}</td>
                <td>{{ $item->frequency }}</td>
                <td>{{ $item->duration }}</td>
                <td>{{ $item->instructions ?? '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    @if($prescription->notes)
    <div class="notes">
        <strong>{{ __('prescriptions.notes') }}:</strong> {{ $prescription->notes }}
    </div>
    @endif

    <div class="footer">
        {{ config('app.name') }} &bull; {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
