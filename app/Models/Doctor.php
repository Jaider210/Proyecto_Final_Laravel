<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    // Relación explícita:
    public function appointments()
    {
        return $this->hasMany(\App\Models\Appointment::class, 'doctor_id', 'id');
    }

}
