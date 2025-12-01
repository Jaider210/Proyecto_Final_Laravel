<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Appointment;
use Inertia\Inertia;
use Illuminate\Support\Facades\Mail;
use App\Mail\AppointmentReserved;
use App\Mail\AppointmentStatusChanged;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');      // opcional: pending, confirmed, rejected
        $doctorId = $request->query('doctor_id'); // opcional

        $query = Appointment::with('doctor')
            ->orderBy('start_time', 'asc');

        if ($status) {
            $query->where('status', $status);
        }

        if ($doctorId) {
            $query->where('doctor_id', $doctorId);
        }

        $appointments = $query->paginate(15);
        $doctors = Doctor::orderBy('name')->get();

        return Inertia::render('Appointments/Index', [
            'appointments' => $appointments,
            'doctors'      => $doctors,
            'filters'      => [
                'status'    => $status,
                'doctor_id' => $doctorId,
            ],
        ]);
    }

    public function create(Request $request)
    {
        $doctorSlug = $request->query('doctor_slug');
        $start = $request->query('start');
        $doctor = Doctor::where('slug', $doctorSlug)->firstOrFail();
        $duration = env('APPOINTMENT_DURATION_MINUTES', 20);

        return Inertia::render('Appointments/Create', [
            'doctor' => $doctor,
            'start' => $start,
            'duration_minutes' => $duration,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'doctor_id'     => 'required|exists:doctors,id',
            'patient_name'  => 'required|string|max:255',
            'patient_email' => 'required|email|max:255',
            'reason'        => 'nullable|string|max:255',
            'start_time'    => 'required|date',
        ]);

        $duration = (int) env('APPOINTMENT_DURATION_MINUTES', 20);

        $start = new \DateTime($request->start_time);
        $hora  = (int) $start->format('H');

        if ($hora < 6 || $hora >= 20) {
            return back()
                ->withErrors(['start_time' => 'Solo se pueden agendar citas entre 06:00 y 20:00.'])
                ->withInput();
        }

        $end = clone $start;
        $end->modify("+{$duration} minutes");

        $startStr = $start->format('Y-m-d H:i:s');
        $endStr   = $end->format('Y-m-d H:i:s');
        $doctorId = $request->doctor_id;

        $colision = Appointment::where('doctor_id', $doctorId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where(function($query) use ($startStr, $endStr) {
                $query->whereBetween('start_time', [$startStr, $endStr])
                      ->orWhereBetween('end_time', [$startStr, $endStr])
                      ->orWhere(function ($q) use ($startStr, $endStr) {
                          $q->where('start_time', '<=', $startStr)
                            ->where('end_time', '>=', $endStr);
                      });
            })
            ->exists();

        if ($colision) {
            return back()
                ->withErrors(['start_time' => 'Este horario ya está ocupado para este médico.'])
                ->withInput();
        }

        // Crear la cita en estado pendiente
        $appointment = Appointment::create([
            'doctor_id'     => $doctorId,
            'patient_name'  => $request->patient_name,
            'patient_email' => $request->patient_email,
            'reason'        => $request->reason,
            'start_time'    => $startStr,
            'end_time'      => $endStr,
            'status'        => 'pending',
        ]);

        // Cargar relación doctor para el correo
        $appointment->load('doctor');

        // Enviar correo de confirmación de solicitud
        Mail::to($appointment->patient_email)->send(
            new AppointmentReserved($appointment)
        );

        return redirect()->route('doctors.show', ['slug' => $request->doctor_slug])
            ->with('success', 'Cita agendada exitosamente.');
    }

    public function accept(Appointment $appointment)
    {
        if ($appointment->status !== 'pending') {
            return back()->with('error', 'Solo se pueden aceptar citas pendientes.');
        }

        $appointment->status = 'confirmed';
        $appointment->save();

        $appointment->load('doctor');

        Mail::to($appointment->patient_email)->send(
            new AppointmentStatusChanged($appointment)
        );

        return back()->with('success', 'Cita aceptada y correo enviado al paciente.');
    }

    public function reject(Appointment $appointment)
    {
        if ($appointment->status !== 'pending') {
            return back()->with('error', 'Solo se pueden rechazar citas pendientes.');
        }

        $appointment->status = 'rejected';
        $appointment->save();

        $appointment->load('doctor');

        Mail::to($appointment->patient_email)->send(
            new AppointmentStatusChanged($appointment)
        );

        return back()->with('success', 'Cita rechazada y correo enviado al paciente.');
    }

    public function complete(Appointment $appointment)
    {
        if ($appointment->status !== 'confirmed') {
            return back()->with('error', 'Solo se pueden completar citas confirmadas.');
        }

        $appointment->status = 'completed';
        $appointment->save();

        return back()->with('success', 'Cita marcada como completada.');
    }


    public function show(string $id) { /* ... */ }
    public function edit(string $id) { /* ... */ }
    public function update(Request $request, string $id) { /* ... */ }
    public function destroy(string $id) { /* ... */ }
}
