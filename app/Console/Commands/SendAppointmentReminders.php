<?php

namespace App\Console\Commands;

use App\Mail\AppointmentNotification;
use App\Models\Appointment;
use App\Services\SmsService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendAppointmentReminders extends Command
{
    protected $signature = 'appointments:send-reminders';
    protected $description = 'Send reminder emails for tomorrow\'s appointments';

    public function handle()
    {
        $tomorrow = now()->addDay()->startOfDay();
        $dayAfter = (clone $tomorrow)->endOfDay();

        $appointments = Appointment::with('patient', 'doctor', 'clinic')
            ->whereBetween('start_at', [$tomorrow, $dayAfter])
            ->whereIn('status', ['scheduled', 'confirmed'])
            ->get();

        $emailCount = 0;
        $smsCount = 0;

        foreach ($appointments as $appointment) {
            $patient = $appointment->patient;

            if ($patient?->email) {
                \App\Services\ClinicMailService::applyClinicMailConfig($appointment->clinic);
                Mail::to($patient->email)->queue(
                    new AppointmentNotification($appointment, 'reminder')
                );
                $emailCount++;
            }

            if ($patient?->phone) {
                try {
                    app(SmsService::class)->send(
                        $patient->phone,
                        "Recordatorio: Cita mañana {$appointment->start_at->format('d/m/Y H:i')} en {$appointment->clinic->name}"
                    );
                    $smsCount++;
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('SMS reminder failed: ' . $e->getMessage());
                }
            }
        }

        $this->info("Sent {$emailCount} email(s) and {$smsCount} SMS(s) for tomorrow's appointments.");
    }
}
