<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminCalendarController extends Controller
{
    public function __invoke(Request $request)
    {
        $doctorSlug = $request->query('doctor_slug');

        $doctors = Doctor::orderBy('name')->get();

        // Si no viene slug, toma el primero para no dejar vacío
        $doctor = $doctorSlug
            ? Doctor::where('slug', $doctorSlug)->first()
            : $doctors->first();

        if (!$doctor) {
            abort(404, 'No hay médicos configurados.');
        }

        // Traer todas las citas de ese médico (el frontend se encarga de la semana)
        $appointments = Appointment::where('doctor_id', $doctor->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('start_time')
            ->get();

        return Inertia::render('Admin/Calendar', [
            'doctor'       => $doctor,
            'doctors'      => $doctors,
            'appointments' => $appointments,
            'filters'      => [
                'doctor_slug' => $doctor->slug,
            ],
        ]);
    }
}
