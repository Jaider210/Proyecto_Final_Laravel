<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;

class DoctorController extends Controller
{
    // Listado de médicos
    public function index()
    {
        $doctors = Doctor::all();

        return Inertia::render('Doctors/Index', [
            'doctors' => $doctors,
        ]);
    }

    // Perfil y agenda de un médico por slug
    public function show($slug)
    {
        $doctor = Doctor::where('slug', $slug)->firstOrFail();

        // Trae TODAS las citas para ese doctor (NO por semana)
        $appointments = $doctor->appointments()
            ->orderBy('start_time')
            ->get();

        // Log para depuración
        Log::info('Citas enviadas doctor', [
            'doctor_id' => $doctor->id,
            'citas' => $appointments->pluck('id', 'start_time')->toArray()
        ]);

        return Inertia::render('Doctors/Show', [
            'doctor' => $doctor,
            'appointments' => $appointments,
        ]);
    }
}
