<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminCalendarController;

// Ruta pública: selector de médico y calendario semanal de disponibilidad
Route::get('/', [DoctorController::class, 'index'])->name('public.home');

// Ruta pública: perfil de médico y próximos espacios disponibles
Route::get('/doctors/{slug}', [DoctorController::class, 'show'])->name('doctors.show');

// Ruta pública: formulario para solicitar/agendar cita
Route::get('/appointments/new', [AppointmentController::class, 'create'])->name('appointments.create');

// Ruta pública: registrar la cita (guarda en estado pendiente)
Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');

// Rutas protegidas: panel administrativo (Jetstream), dashboard y gestión de citas
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    // Dashboard principal resumido
    Route::get('/home', HomeController::class)->name('home');

    // (opcional) dashboard original de Jetstream
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');

    // Calendario semanal administrativo por médico
    Route::get('/admin/calendar', AdminCalendarController::class)
        ->name('admin.calendar');

    // Aceptar y rechazar citas
    Route::post('/appointments/{appointment}/accept', [AppointmentController::class, 'accept'])
        ->name('appointments.accept');

    Route::post('/appointments/{appointment}/reject', [AppointmentController::class, 'reject'])
        ->name('appointments.reject');

    // Marcar cita como completada
    Route::post('/appointments/{appointment}/complete', [AppointmentController::class, 'complete'])
        ->name('appointments.complete');

    // Listar y filtrar citas
    Route::get('/admin/appointments', [AppointmentController::class, 'index'])
        ->name('appointments.index');
});
