<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>{{ __('Cita cancelada') }}</title>
<style>
    * { font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; }
    body { padding: 2rem; }
    h1 { font-size: 16pt; color: #dc2626; margin-bottom: .5rem; }
    .details { margin: 1.5rem 0; }
    .details td { padding: 4px 12px 4px 0; }
    .label { color: #666; }
</style></head>
<body>
    <h1>{{ __('Cita cancelada') }}</h1>
    <p>{{ __('Hola') }} <strong>{{ $appointment->patient->full_name }}</strong>,</p>
    <p>{{ __('Tu cita programada ha sido cancelada.') }}</p>

    <table class="details">
        <tr><td class="label">{{ __('Doctor') }}:</td><td>{{ $appointment->doctor->name }}</td></tr>
        <tr><td class="label">{{ __('app.date') }}:</td><td>{{ $appointment->start_at->format('d/m/Y') }}</td></tr>
        <tr><td class="label">{{ __('app.time') }}:</td><td>{{ $appointment->start_at->format('H:i') }}</td></tr>
        @if($reason)
        <tr><td class="label">{{ __('Motivo') }}:</td><td>{{ $reason }}</td></tr>
        @endif
    </table>

    <p style="color:#666; font-size:8pt;">{{ __('Si deseas agendar una nueva cita, puedes hacerlo a través de nuestro portal.') }}</p>
</body>
</html>
