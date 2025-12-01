<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Appointment;
use App\Models\Doctor;

class AppointmentSeeder extends Seeder
{
    public function run()
    {
        $doctors = Doctor::all();

        $pacientes = [
            ['name' => 'Jaider Ramírez', 'email' => 'jaider.ramirez@mail.com', 'phone' => '3108765432'],
            ['name' => 'Sofía Gómez', 'email' => 'sofia.gomez@mail.com', 'phone' => '3201112233'],
            ['name' => 'Mario Velásquez', 'email' => 'mario.velasquez@mail.com', 'phone' => '3103334444'],
            ['name' => 'Laura Díaz', 'email' => 'laura.diaz@mail.com', 'phone' => '3152223355'],
            ['name' => 'Sara Méndez', 'email' => 'sara.mendez@mail.com', 'phone' => '3128887771'],
            ['name' => 'Andrés López', 'email' => 'andres.lopez@mail.com', 'phone' => '3125556666'],
            ['name' => 'Carlos Ruiz', 'email' => 'carlos.ruiz@mail.com', 'phone' => '3174442233'],
            ['name' => 'Nathalie Pinto', 'email' => 'nathalie.pinto@mail.com', 'phone' => '3132277995'],
            ['name' => 'Franco Espinoza', 'email' => 'franco.espinoza@mail.com', 'phone' => '3106661100'],
            ['name' => 'Valeria Suárez', 'email' => 'valeria.suarez@mail.com', 'phone' => '3113849932'],
            ['name' => 'Rodrigo Salinas', 'email' => 'rodrigo.salinas@mail.com', 'phone' => '3117895230'],
            ['name' => 'Martina Ferrer', 'email' => 'martina.ferrer@mail.com', 'phone' => '3124448899'],
            ['name' => 'Daniel Gil', 'email' => 'daniel.gil@mail.com', 'phone' => '3201122334'],
            ['name' => 'Luciana Paredes', 'email' => 'luciana.paredes@mail.com', 'phone' => '3144456678'],
            ['name' => 'Ricardo Ibáñez', 'email' => 'ricardo.ibanez@mail.com', 'phone' => '3139982445'],
        ];

        foreach (range(0, 14) as $i) {
            Appointment::create([
                'doctor_id' => $doctors[$i % $doctors->count()]->id,
                'patient_name' => $pacientes[$i]['name'],
                'patient_email' => $pacientes[$i]['email'],
                'patient_phone' => $pacientes[$i]['phone'],
                'start_time' => now()->addDays($i)->setTime(8 + ($i % 6), 0),
                'end_time' => now()->addDays($i)->setTime(8 + ($i % 6), 45),
                'status' => 'pending',
                'notes' => 'Consulta general de cardiología. ECG y valoración de síntomas.',
            ]);
        }
    }
}
