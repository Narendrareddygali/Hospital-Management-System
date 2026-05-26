<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    protected $fillable = ['name', 'type', 'location', 'latitude', 'longitude', 'emergency_status', 'beds', 'services'];

    protected $casts = [
        'services' => 'array',
        'emergency_status' => 'boolean',
    ];

    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }
}
