<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = ['name', 'specialization', 'hospital_id', 'availability', 'rating'];

    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }
}
