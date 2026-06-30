<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentNotification extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Appointment $appointment,
        public string $type, // confirmed, cancelled, reminder
        public ?string $reason = null,
    ) {}

    public function envelope(): Envelope
    {
        $subjects = [
            'confirmed' => __('Cita confirmada'),
            'cancelled' => __('Cita cancelada'),
            'reminder'  => __('Recordatorio de cita'),
        ];

        return new Envelope(
            subject: $subjects[$this->type] ?? __('Notificación de cita'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: "emails.appointments.{$this->type}",
        );
    }
}
