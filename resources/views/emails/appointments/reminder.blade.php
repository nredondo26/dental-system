<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>{{ __('Recordatorio de cita') }}</title>
<style>
    * { font-family: 'DejaVu Sans', sans-serif; font-size: 10pt; }
    body { padding: 2rem; }
    h1 { font-size: 16pt; color: #ca8a04; margin-bottom: .5rem; }
    .details { margin: 1.5rem 0; }
    .details td { padding: 4px 12px 4px 0; }
    .label { color: #666; }
</style></head>
<body>
    <h1>{{ __('Recordatorio de cita') }}</h1>
    <p>{{ __('Hola') }} <strong>{{ $appointment->patient->full_name }}</strong>,</p>
    <p>{{ __('Te recordamos que tienes una cita próxima:') }}</p>

    <table class="details">
        <tr><td class="label">{{ __('Doctor') }}:</td><td><strong>{{ $appointment->doctor->name }}</strong></td></tr>
        <tr><td class="label">{{ __('app.date') }}:</td><td>{{ $appointment->start_at->format('d/m/Y') }}</td></tr>
        <tr><td class="label">{{ __('app.time') }}:</td><td>{{ $appointment->start_at->format('H:i') }}</td></tr>
    </table>

    <p style="color:#666; font-size:8pt;">{{ __('Por favor llega 10 minutos antes de tu cita. Si necesitas cancelar o reagendar, hazlo con al menos 24 horas de anticipación.') }}</p>
</body>
</html>
