<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TriagePatient extends Model
{
    protected $fillable = [
        'patient_name',
        'condition',
        'severity',   // 1 = Life-Threatening, 2 = Urgent, 3 = Stable, 4 = Minor
        'status',     // waiting | admitted
    ];

    /**
     * Scope: only patients currently waiting in the queue.
     */
    public function scopeWaiting($query)
    {
        return $query->where('status', 'waiting')->orderBy('severity');
    }
}
