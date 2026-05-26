<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\JsonResponse;

class DoctorController extends Controller
{
    /**
     * GET /api/doctors
     * Return all doctors with their hospital name.
     */
    public function index(): JsonResponse
    {
        return response()->json(
            Doctor::with('hospital')->get()->map(fn($d) => [
                'id'             => (string) $d->id,
                'name'           => $d->name,
                'specialty'      => $d->specialization,
                'specialization' => $d->specialization,
                'availability'   => $d->availability,
                'rating'         => $d->rating,
                'hospital'       => $d->hospital?->name ?? 'Independent',
            ])
        );
    }

    /**
     * GET /api/doctors/{doctor}
     * Return a single doctor with hospital details.
     */
    public function show(Doctor $doctor): JsonResponse
    {
        return response()->json([
            'id'             => (string) $doctor->id,
            'name'           => $doctor->name,
            'specialty'      => $doctor->specialization,
            'specialization' => $doctor->specialization,
            'availability'   => $doctor->availability,
            'rating'         => $doctor->rating,
            'hospital'       => $doctor->hospital?->name ?? 'Independent',
        ]);
    }
}
