<?php

namespace App\Services;

use App\Models\Clinic;
use Illuminate\Support\Facades\Mail;

class ClinicMailService
{
    public static function applyClinicMailConfig(?Clinic $clinic): void
    {
        if (!$clinic || !$clinic->mail_settings || empty($clinic->mail_settings['host'])) {
            return;
        }

        $ms = $clinic->mail_settings;

        config([
            'mail.mailers.smtp.host'       => $ms['host'],
            'mail.mailers.smtp.port'       => $ms['port'] ?? 587,
            'mail.mailers.smtp.username'   => $ms['username'] ?? '',
            'mail.mailers.smtp.password'   => $ms['password'] ?? '',
            'mail.mailers.smtp.encryption' => $ms['encryption'] ?? 'tls',
            'mail.from.address'            => $ms['from_address'] ?? $clinic->email ?? config('mail.from.address'),
            'mail.from.name'               => $ms['from_name'] ?? $clinic->name,
        ]);
    }

    public static function mailer(?Clinic $clinic): \Illuminate\Mail\Mailer
    {
        static::applyClinicMailConfig($clinic);
        return Mail::mailer('smtp');
    }
}
