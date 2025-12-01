<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AppointmentStatusChanged extends Mailable
{
    use Queueable, SerializesModels;

    public Appointment $appointment;

    /**
     * Create a new message instance.
     */
    public function __construct(Appointment $appointment)
    {
        $this->appointment = $appointment;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $appt = $this->appointment;

        $subject = $appt->status === 'confirmed'
            ? 'Tu cita ha sido aceptada'
            : 'Tu cita ha sido rechazada';

        return $this->subject($subject)
            ->view('emails.appointment_status_changed')
            ->with([
                'appointment' => $appt,
                'doctor'      => $appt->doctor,
            ]);
    }
}
