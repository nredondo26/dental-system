<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>{{ __('Cita confirmada') }}</title>
<style>
    * { font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; }
    body { padding: 2rem; }
    h1 { font-size: 16pt; color: #2563eb; margin-bottom: .5rem; }
    .details { margin: 1.5rem 0; }
    .details td { padding: 4px 12px 4px 0; }
    .label { color: #666; }
</style></head>
<body>
    <h1>{{ __('Cita confirmada') }}</h1>
    <p>{{ __('Hola') }} <strong>{{ $appointment->patient->full_name }}</strong>,</p>
    <p>{{ __('Tu cita ha sido confirmada con los siguientes detalles:') }}</p>

    <table class="details">
        <tr><td class="label">{{ __('Doctor') }}:</td><td><strong>{{ $appointment->doctor->name }}</strong></td></tr>
        <tr><td class="label">{{ __('app.date') }}:</td><td>{{ $appointment->start_at->format('d/m/Y') }}</td></tr>
        <tr><td class="label">{{ __('app.time') }}:</td><td>{{ $appointment->start_at->format('H:i') }} - {{ $appointment->end_at->format('H:i') }}</td></tr>
        <tr><td class="label">{{ __('app.notes') }}:</td><td>{{ $appointment->notes ?? '—' }}</td></tr>
    </table>

    <p style="color:#666; font-size:8pt;">{{ __('Si no puedes asistir, por favor cancela o reagenda tu cita con anticipación.') }}</p>
</body>
</html>
