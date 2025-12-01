<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AppointmentReserved extends Mailable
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
        $doctor = $appt->doctor;

        return $this->subject('Confirmación de solicitud de cita')
            ->view('emails.appointment_reserved')
            ->with([
                'appointment' => $appt,
                'doctor'      => $doctor,
            ]);
    }
}
