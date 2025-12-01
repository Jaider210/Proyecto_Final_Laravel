<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Doctor;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Appointment>
 */
class AppointmentFactory extends Factory
{
    public function definition(): array
    {
        $doctor = Doctor::inRandomOrder()->first();
        $start = $this->faker->dateTimeBetween('now', '+7 days');
        $durationMinutes = env('APPOINTMENTDURATIONMINUTES', 20); // configurable
        $end = (clone $start)->modify("+{$durationMinutes} minutes");

        return [
            'doctor_id' => $doctor->id,
            'patient_name' => $this->faker->name,
            'patient_email' => $this->faker->safeEmail,
            'patient_phone' => $this->faker->phoneNumber,
            'start_time' => $start,
            'end_time' => $end,
            'status' => $this->faker->randomElement(['pending', 'confirmed']),
            'notes' => $this->faker->sentence(8),
        ];
    }
}
