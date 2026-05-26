<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'doctor_id',
        'doctor_name',
        'specialization',
        'appointment_date',
        'status',
    ];

    /**
     * Relationship: an appointment belongs to a doctor.
     */
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
