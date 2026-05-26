<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use Illuminate\Http\JsonResponse;

class HospitalController extends Controller
{
    /**
     * GET /api/hospitals
     * Return all hospitals as JSON.
     */
    public function index(): JsonResponse
    {
        return response()->json(Hospital::all());
    }

    /**
     * GET /api/hospitals/{hospital}
     * Return a single hospital with its doctors.
     */
    public function show(Hospital $hospital): JsonResponse
    {
        return response()->json($hospital->load('doctors'));
    }

    /**
     * GET /api/emergency
     * Return hospitals with active emergency status, ordered by available beds.
     */
    public function emergency(): JsonResponse
    {
        return response()->json(
            Hospital::where('emergency_status', true)
                ->orderBy('beds', 'desc')
                ->get()
        );
    }

    /**
     * PUT /api/hospitals/{hospital}/beds
     * Update the bed capacity of a hospital dynamically.
     */
    public function updateBeds(\Illuminate\Http\Request $request, Hospital $hospital): JsonResponse
    {
        $request->validate([
            'beds' => 'required|integer|min:0'
        ]);

        $hospital->update([
            'beds' => $request->input('beds')
        ]);

        return response()->json([
            'success' => true,
            'hospital' => $hospital
        ]);
    }
}

