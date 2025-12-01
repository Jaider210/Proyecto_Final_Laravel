<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function __invoke(Request $request)
    {
        $doctorId = $request->query('doctor_id');

        $baseQuery = Appointment::with('doctor')
            ->whereIn('status', ['confirmed', 'pending'])
            ->orderBy('start_time');

        if ($doctorId) {
            $baseQuery->where('doctor_id', $doctorId);
        }

        $pendingCount = Appointment::when($doctorId, fn ($q) => $q->where('doctor_id', $doctorId))
            ->where('status', 'pending')
            ->count();

        $nextConfirmed = (clone $baseQuery)
            ->where('status', 'confirmed')
            ->where('start_time', '>=', now())
            ->limit(5)
            ->get();

        $doctors = Doctor::orderBy('name')->get();

        return Inertia::render('Dashboard/Index', [
            'pending_count'   => $pendingCount,
            'next_confirmed'  => $nextConfirmed,
            'doctors'         => $doctors,
            'filters'         => [
                'doctor_id' => $doctorId,
            ],
        ]);
    }
}
