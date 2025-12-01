<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;

class DoctorSeeder extends Seeder
{
    public function run()
    {
        Doctor::insert([
            [
                'name' => 'Dr. Freeman Schaefer',
                'profile' => 'Especialista en hipertensión arterial y ecocardiografía clínica.',
                'email' => 'freeman.schaefer@hospitalcardio.com',
                'phone' => '3116543210',
                'slug' => 'freeman-schaefer-83'
            ],
            [
                'name' => 'Dra. Ciara Botsford',
                'profile' => 'Cardióloga intervencionista, enfoque en cardiopatía isquémica.',
                'email' => 'ciara.botsford@hospitalcardio.com',
                'phone' => '3118885544',
                'slug' => 'ciara-botsford-9239'
            ],
            [
                'name' => 'Dr. Mateo Bertram',
                'profile' => 'Especialista en insuficiencia cardíaca y rehabilitación cardiovascular.',
                'email' => 'mateo.bertram@hospitalcardio.com',
                'phone' => '3127896655',
                'slug' => 'mateo-bertram-24'
            ],
            [
                'name' => 'Dra. Zoe Kessler',
                'profile' => 'Cardióloga pediatra, consulta a niños con cardiopatías congénitas.',
                'email' => 'zoe.kessler@hospitalcardio.com',
                'phone' => '3139981122',
                'slug' => 'zoe-kessler-412'
            ],
            [
                'name' => 'Dr. Bruno Renner',
                'profile' => 'Enfoque en electrofisiología y arritmias cardíacas.',
                'email' => 'bruno.renner@hospitalcardio.com',
                'phone' => '3145329001',
                'slug' => 'bruno-renner-57'
            ],
            [
                'name' => 'Dra. Lucía Moreira',
                'profile' => 'Cardióloga clínica, especialista en prevención secundaria.',
                'email' => 'lucia.moreira@hospitalcardio.com',
                'phone' => '3147658809',
                'slug' => 'lucia-moreira-118'
            ],
            [
                'name' => 'Dr. Augusto Martel',
                'profile' => 'Cardiocirujano, enfoque en revascularización y bypass.',
                'email' => 'augusto.martel@hospitalcardio.com',
                'phone' => '3120235789',
                'slug' => 'augusto-martel-293'
            ],
            [
                'name' => 'Dra. Helena Caruso',
                'profile' => 'Especialista en insuficiencia cardíaca y VAD.',
                'email' => 'helena.caruso@hospitalcardio.com',
                'phone' => '3136548899',
                'slug' => 'helena-caruso-827'
            ],
            [
                'name' => 'Dr. Nico Stein',
                'profile' => 'Expertise en imagenología cardiovascular y TAC coronario.',
                'email' => 'nico.stein@hospitalcardio.com',
                'phone' => '3149992233',
                'slug' => 'nico-stein-105'
            ],
            [
                'name' => 'Dra. Amelia Ricci',
                'profile' => 'Cardióloga con experiencia en rehabilitación cardíaca.',
                'email' => 'amelia.ricci@hospitalcardio.com',
                'phone' => '3123587421',
                'slug' => 'amelia-ricci-671'
            ],
            [
                'name' => 'Dr. Pablo Cortés',
                'profile' => 'Electrofisiólogo con subespecialidad en marcapasos.',
                'email' => 'pablo.cortes@hospitalcardio.com',
                'phone' => '3115528844',
                'slug' => 'pablo-cortes-335'
            ],
            [
                'name' => 'Dra. Salma Vega',
                'profile' => 'Cardióloga de adultos, especialista en enfermedades de válvula.',
                'email' => 'salma.vega@hospitalcardio.com',
                'phone' => '3132899055',
                'slug' => 'salma-vega-921'
            ],
            [
                'name' => 'Dr. Jorge Méndez',
                'profile' => 'Cardiopatía crítica y shock cardiogénico. Experiencia UCI.',
                'email' => 'jorge.mendez@hospitalcardio.com',
                'phone' => '3145230911',
                'slug' => 'jorge-mendez-114'
            ],
            [
                'name' => 'Dra. Beatriz Storni',
                'profile' => 'Enfoque en prevención de infarto y control lipídico.',
                'email' => 'beatriz.storni@hospitalcardio.com',
                'phone' => '3127681133',
                'slug' => 'beatriz-storni-62'
            ],
            [
                'name' => 'Dr. Tomás Araujo',
                'profile' => 'Especialista en estudios de esfuerzo y ergometría.',
                'email' => 'tomas.araujo@hospitalcardio.com',
                'phone' => '3119876543',
                'slug' => 'tomas-araujo-781'
            ]
        ]);
    }
}
